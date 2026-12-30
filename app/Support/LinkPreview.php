<?php

namespace App\Support;

use App\Models\ForumThread;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * The picture of a cadre's reel or post, for the Feed tiles.
 * YouTube pictures come straight from YouTube. For Instagram, Facebook, X and the rest we read the page's
 * preview picture (og:image) the way link previews in WhatsApp do, and keep a small copy: their picture links expire.
 */
class LinkPreview
{
    private const UA = 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)';

    /** Fetch after the page is sent, so posting never waits. */
    public static function later(ForumThread $t): void
    {
        if ($t->link_url && ! YouTube::id($t->link_url) && $t->link_image === null) {
            \Illuminate\Support\defer(fn () => self::grab($t));
        }
    }

    /** Save the picture for this post. Returns true when one was saved. */
    public static function grab(ForumThread $t): bool
    {
        try {
            $img = self::imageUrl($t->link_url);
            $path = $img ? self::store($img, $t->id) : null;
        } catch (\Throwable $e) {
            report($e);
            $path = null;
        }
        $t->forceFill(['link_image' => $path ?? '-'])->saveQuietly();

        return (bool) $path;
    }

    /** The og:image (or twitter:image) of a page. */
    public static function imageUrl(string $url): ?string
    {
        $r = Http::timeout(10)->withHeaders(['User-Agent' => self::UA, 'Accept-Language' => 'en'])->get($url);
        if (! $r->successful()) {
            return null;
        }
        $html = substr($r->body(), 0, 600000);
        foreach (['og:image:secure_url', 'og:image', 'twitter:image'] as $key) {
            $k = preg_quote($key, '~');
            if (preg_match('~<meta[^>]+(?:property|name)=["\']'.$k.'["\'][^>]*content=["\']([^"\']+)~i', $html, $m)
                || preg_match('~<meta[^>]+content=["\']([^"\']+)["\'][^>]*(?:property|name)=["\']'.$k.'["\']~i', $html, $m)) {
                $src = html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5);
                if (str_starts_with($src, '//')) {
                    $src = 'https:'.$src;
                }

                return filter_var($src, FILTER_VALIDATE_URL) && preg_match('~^https?://~', $src) ? $src : null;
            }
        }

        return null;
    }

    /** Download, shrink to 540px wide and save as JPEG on the public disk. */
    private static function store(string $src, int $id): ?string
    {
        $r = Http::timeout(15)->withHeaders(['User-Agent' => self::UA])->get($src);
        $bytes = $r->successful() ? $r->body() : '';
        if ($bytes === '' || strlen($bytes) > 8 * 1024 * 1024 || ! @getimagesizefromstring($bytes)) {
            return null;
        }
        $im = @imagecreatefromstring($bytes);
        if (! $im) {
            return null;
        }
        $w = imagesx($im);
        $h = imagesy($im);
        if ($w > 540) {
            $im = imagescale($im, 540, (int) round($h * 540 / $w), IMG_BICUBIC) ?: $im;
        }
        ob_start();
        imagejpeg($im, null, 82);
        $jpg = ob_get_clean();
        $path = 'feed/'.$id.'-'.substr(md5($src), 0, 8).'.jpg';
        Storage::disk('public')->put($path, $jpg);

        return $path;
    }
}
