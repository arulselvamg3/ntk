<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * One set of list filters for the portal pages: words, cadre name, channel, district and a date range.
 * The same request keys everywhere: q, who, channel, district, from, to.
 */
class ListFilter
{
    /** Channels a reel or post can be on, matched by its link. */
    public const CHANNELS = [
        'youtube' => ['YouTube', ['%youtube.com%', '%youtu.be%']],
        'instagram' => ['Instagram', ['%instagram.com%']],
        'facebook' => ['Facebook', ['%facebook.com%', '%fb.watch%']],
        'x' => ['X', ['%twitter.com%', '%://x.com%', '%.x.com%']],
    ];

    public const KEYS = ['q', 'who', 'channel', 'district', 'from', 'to'];

    /** [from, to] as Carbon (start/end of day) or null. A single day works with only "from". */
    public static function dates(Request $request): array
    {
        $parse = fn ($v) => rescue(fn () => $v ? Carbon::createFromFormat('!Y-m-d', (string) $v) : null, null, false);
        $from = $parse($request->from);
        $to = $parse($request->to);
        if ($from && $to && $to->lt($from)) {
            [$from, $to] = [$to, $from];
        }

        return [$from?->startOfDay(), $to?->endOfDay()];
    }

    public static function dateRange(Builder $q, Request $request, string $column = 'created_at'): Builder
    {
        [$from, $to] = self::dates($request);
        $isDate = $column === 'clip_date';

        return $q->when($from, fn ($w) => $w->where($column, '>=', $isDate ? $from->toDateString() : $from))
            ->when($to, fn ($w) => $w->where($column, '<=', $isDate ? $to->toDateString() : $to));
    }

    /** Filters for cadres' threads (Feed, Discuss): words, cadre name, district, channel, dates. */
    public static function threads(Builder $q, Request $request): Builder
    {
        $words = trim((string) $request->q);
        $who = trim((string) $request->who);
        $district = trim((string) $request->district);
        $channel = array_key_exists((string) $request->channel, self::CHANNELS) ? $request->channel : null;

        $q->when($words !== '', fn ($w) => $w->where(fn ($x) => $x->where('title', 'like', "%{$words}%")->orWhere('body', 'like', "%{$words}%")))
            ->when($who !== '', fn ($w) => $w->whereHas('cadre', fn ($c) => $c->where('name', 'like', "%{$who}%")))
            ->when($district !== '', fn ($w) => $w->whereHas('cadre', fn ($c) => $c->where('district', $district)))
            ->when($channel, fn ($w) => $w->where(function ($x) use ($channel) {
                foreach (self::CHANNELS[$channel][1] as $pattern) {
                    $x->orWhere('link_url', 'like', $pattern);
                }
            }));

        return self::dateRange($q, $request);
    }

    /** How many filters are in use (for the "Filters (2)" button). */
    public static function active(Request $request, array $keys = self::KEYS): int
    {
        return collect($keys)->filter(fn ($k) => filled($request->input($k)))->count();
    }
}
