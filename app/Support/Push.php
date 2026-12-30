<?php

namespace App\Support;

use App\Models\Cadre;
use App\Models\PushLog;
use App\Models\PushSubscription;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

/**
 * Push notifications to the two apps: cadres (portal) and staff (admin).
 * Nothing is sent unless push is switched on in Admin → Push notifications; each kind has its own switch.
 * Failures never break the page that triggered them.
 */
class Push
{
    /** Kind => [label, who gets it] */
    public const TYPES = [
        'new_video' => ['New video for the day', 'Cadres'],
        'party_news' => ['New party news or notice', 'Cadres'],
        'reply' => ['Someone replied to my post or comment', 'Cadres'],
        'account' => ['Account verified / rejected / suspended', 'Cadres'],
        'suggestion_reply' => ['Reply to a suggestion', 'Cadres'],
        'staff_new_cadre' => ['New cadre registered', 'Staff'],
        'staff_new_message' => ['New contact message', 'Staff'],
        'staff_new_suggestion' => ['New suggestion from a cadre', 'Staff'],
        'staff_flag' => ['A post or comment was reported', 'Staff'],
    ];

    /** Which staff permission a staff alert needs. */
    private const STAFF_PERMISSION = [
        'staff_new_cadre' => 'cadres.view',
        'staff_new_message' => 'messages.view',
        'staff_new_suggestion' => 'suggestions.view',
        'staff_flag' => 'forum.view',
    ];

    public static function on(): bool
    {
        return Setting::get('push_enabled') === '1';
    }

    public static function enabled(string $type): bool
    {
        return self::on() && Setting::get('push_t_'.$type, '1') === '1';
    }

    /** Send to cadres. $cadres: ids, a query, or null for every verified cadre. Returns [sent, failed]. */
    public static function toCadres(string $type, string $title, string $body, string $url, $cadres = null, ?string $audience = null, ?string $by = null, bool $force = false): array
    {
        if (! $force && ! self::enabled($type)) {
            return [0, 0];
        }
        $ids = match (true) {
            $cadres === null => Cadre::where('status', 'verified')->pluck('id'),
            $cadres instanceof \Illuminate\Database\Eloquent\Builder => $cadres->pluck('id'),
            default => collect((array) $cadres),
        };

        return self::send('cadre', $ids, $type, $title, $body, $url, $audience ?? 'Cadres', $by);
    }

    /** Send a staff alert to every active CMS user who may see that module. */
    public static function toStaff(string $type, string $title, string $body, string $url, ?array $userIds = null, bool $force = false): array
    {
        if (! $force && ! self::enabled($type)) {
            return [0, 0];
        }
        $perm = self::STAFF_PERMISSION[$type] ?? null;
        $ids = $userIds !== null ? collect($userIds) : User::where('is_active', true)->get()
            ->filter(fn ($u) => $u->canEnterAdmin() && (! $perm || $u->canAccess($perm)))->pluck('id');

        return self::send('user', $ids, $type, $title, $body, $url, 'Staff', null);
    }

    /** Encrypt and post to each device; drop devices the push service says are gone. */
    private static function send(string $ownerType, Collection $ownerIds, string $type, string $title, string $body, string $url, string $audience, ?string $by): array
    {
        $subs = $ownerIds->isEmpty() ? collect() : PushSubscription::where('owner_type', $ownerType)->whereIn('owner_id', $ownerIds->all())->get();
        $sent = $failed = 0;

        if ($subs->isNotEmpty()) {
            try {
                $payload = json_encode([
                    'title' => mb_substr($title, 0, 120), 'body' => mb_substr($body, 0, 240), 'url' => $url,
                    'tag' => $type, 'icon' => asset('icons/'.($ownerType === 'user' ? 'admin' : 'portal').'-192.png'),
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                $subject = 'mailto:'.(Mailer::adminAddress() ?: 'it-wing@'.(parse_url(config('app.url'), PHP_URL_HOST) ?: 'localhost'));

                foreach ($subs->chunk(50) as $chunk) {
                    $responses = Http::pool(fn ($pool) => $chunk->map(fn ($s) => $pool->as((string) $s->id)
                        ->timeout(15)->withHeaders([
                            'TTL' => '86400', 'Urgency' => 'normal', 'Content-Encoding' => 'aes128gcm',
                            'Authorization' => WebPush::authorization($s->endpoint, $subject),
                        ])->withBody(WebPush::encrypt($payload, $s->p256dh, $s->auth), 'application/octet-stream')
                        ->post($s->endpoint))->all());

                    foreach ($chunk as $s) {
                        $r = $responses[(string) $s->id] ?? null;
                        if ($r instanceof \Illuminate\Http\Client\Response && $r->successful()) {
                            $sent++;
                            $s->forceFill(['last_sent_at' => now()])->save();
                        } else {
                            $failed++;
                            if ($r instanceof \Illuminate\Http\Client\Response && in_array($r->status(), [404, 410], true)) {
                                $s->delete(); // the phone unsubscribed or the app was removed
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
                report($e);
                $failed = max($failed, $subs->count() - $sent);
            }
        }

        if ($subs->isEmpty() && ! $by) {
            return [0, 0]; // nobody has the app with notifications on: nothing to log
        }
        PushLog::create(['type' => $type, 'title' => mb_substr($title, 0, 150), 'body' => mb_substr($body, 0, 300), 'url' => mb_substr($url, 0, 300),
            'audience' => mb_substr($audience, 0, 120), 'sent' => $sent, 'failed' => $failed, 'sent_by' => $by]);

        return [$sent, $failed];
    }

    /* ---------- events (run after the page is sent, so saving never waits for the push services) ---------- */

    public static function later(callable $fn): void
    {
        if (! self::on()) {
            return;
        }
        \Illuminate\Support\defer(function () use ($fn) {
            try {
                $fn();
            } catch (\Throwable $e) {
                report($e);
            }
        });
    }

    /** A published resource dated today: tell every cadre whose level may open it. */
    public static function newVideo(\App\Models\Resource $r): void
    {
        if (! $r->is_published || ! $r->clip_date || ! $r->clip_date->isToday()) {
            return;
        }
        $levels = array_values(array_filter(array_keys(Portal::LEVELS), fn ($l) => Portal::levelRank($l) >= Portal::levelRank($r->min_level)));
        self::later(fn () => self::toCadres('new_video', 'இன்றைய காணொளி வந்துவிட்டது', $r->title_ta ?: $r->title,
            route('portal.library.show', $r), Cadre::where('status', 'verified')->whereIn('level', $levels)));
    }

    public static function partyNews(string $title, string $url): void
    {
        self::later(fn () => self::toCadres('party_news', 'கட்சிச் செய்தி', $title, $url));
    }

    /** Tell the thread's author and the author of the comment being answered (never the one who wrote it). */
    public static function reply(\App\Models\ForumThread $thread, \App\Models\ForumReply $reply): void
    {
        $ids = collect([$thread->cadre_id, $reply->parent?->cadre_id])->filter()->unique()->reject(fn ($id) => $id === $reply->cadre_id)->values();
        if ($ids->isEmpty()) {
            return;
        }
        $who = $reply->cadre?->name ?? 'ஒருவர்';
        self::later(fn () => self::toCadres('reply', $who.' பதில் எழுதினார்', \Illuminate\Support\Str::limit($thread->title.': '.$reply->body, 200),
            route('portal.forum.thread', $thread).'#c'.$reply->id, $ids->all()));
    }

    public static function account(Cadre $c): void
    {
        $text = ['verified' => ['உங்கள் கணக்கு தயார்', 'IT Wing போர்டல் திறந்துவிட்டது. உள்நுழையுங்கள்.'],
            'rejected' => ['பதிவு ஏற்கப்படவில்லை', 'உங்கள் மாவட்ட IT Wing ஒருங்கிணைப்பாளரை அணுகவும்.'],
            'suspended' => ['கணக்கு நிறுத்தப்பட்டது', 'உங்கள் மாவட்ட IT Wing ஒருங்கிணைப்பாளரை அணுகவும்.']][$c->status] ?? null;
        if ($text) {
            self::later(fn () => self::toCadres('account', $text[0], $text[1], route('portal.dashboard'), [$c->id]));
        }
    }

    public static function suggestionReply(\App\Models\Suggestion $s): void
    {
        if ($s->cadre_id && $s->reply) {
            self::later(fn () => self::toCadres('suggestion_reply', 'உங்கள் கருத்துக்கு பதில்', \Illuminate\Support\Str::limit($s->subject.': '.$s->reply, 200),
                route('portal.suggestions'), [$s->cadre_id]));
        }
    }

    public static function staff(string $type, string $title, string $body, string $url): void
    {
        self::later(fn () => self::toStaff($type, $title, $body, $url));
    }

    /** How many devices have notifications on: ['cadre' => n, 'user' => n]. */
    public static function counts(): array
    {
        $c = PushSubscription::selectRaw('owner_type, count(*) n')->groupBy('owner_type')->pluck('n', 'owner_type');

        return ['cadre' => (int) ($c['cadre'] ?? 0), 'user' => (int) ($c['user'] ?? 0)];
    }

    /** Save a device for this owner (one row per browser endpoint). */
    public static function subscribe(string $ownerType, int $ownerId, array $d, ?string $device): PushSubscription
    {
        return PushSubscription::updateOrCreate(['endpoint_hash' => PushSubscription::hashOf($d['endpoint'])], [
            'owner_type' => $ownerType, 'owner_id' => $ownerId, 'endpoint' => $d['endpoint'],
            'p256dh' => $d['keys']['p256dh'], 'auth' => $d['keys']['auth'], 'device' => $device ? mb_substr($device, 0, 120) : null,
        ]);
    }

    public static function subscribeRules(): array
    {
        return ['endpoint' => 'required|url:https|max:1000', 'keys.p256dh' => 'required|string|max:200', 'keys.auth' => 'required|string|max:100'];
    }
}
