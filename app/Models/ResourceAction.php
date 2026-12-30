<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/** One thing a cadre did with a library item: opened it, shared it on an app, or posted their own reel from it. */
class ResourceAction extends Model
{
    public const UPDATED_AT = null;

    /** Apps a cadre can share to from the item page. [label, icon] */
    public const PLATFORMS = [
        'whatsapp' => ['WhatsApp', 'whatsapp'],
        'facebook' => ['Facebook', 'facebook'],
        'x' => ['X', 'twitter'],
        'telegram' => ['Telegram', 'share'],
        'copy' => ['Copy link', 'share'],
        'phone' => ['Other apps', 'share'],
    ];

    protected $fillable = ['resource_id', 'cadre_id', 'action', 'platform'];

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function cadre()
    {
        return $this->belongsTo(Cadre::class);
    }

    /** Record it once; doing it again changes nothing. */
    public static function record(Resource $resource, Cadre $cadre, string $action, string $platform = ''): void
    {
        static::firstOrCreate(['resource_id' => $resource->id, 'cadre_id' => $cadre->id, 'action' => $action, 'platform' => $platform]);
    }

    /** What this cadre has done for each item: [resource_id => ['open' => true, 'share' => true, 'post' => true]] */
    public static function progressFor(Cadre $cadre, Collection|array $resourceIds): array
    {
        $out = [];
        static::where('cadre_id', $cadre->id)->whereIn('resource_id', collect($resourceIds)->all())
            ->get(['resource_id', 'action'])->each(function ($a) use (&$out) { $out[$a->resource_id][$a->action] = true; });

        return $out;
    }

    /** Link that opens the app's share screen with the item's link. */
    public static function shareUrl(string $platform, string $url, string $text): ?string
    {
        $u = rawurlencode($url);
        $t = rawurlencode($text);

        return match ($platform) {
            'whatsapp' => "https://wa.me/?text={$t}%20{$u}",
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$u}",
            'x' => "https://twitter.com/intent/tweet?url={$u}&text={$t}",
            'telegram' => "https://t.me/share/url?url={$u}&text={$t}",
            default => null,
        };
    }
}
