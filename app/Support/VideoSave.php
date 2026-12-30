<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * "Download" for a video that lives on a social site, when the IT Wing has not added the original file.
 * Facebook: asks the public helper used by FIPY_downloader (github.com/JoshimOfficial/FIPY_downloader) for the video file
 * and sends the phone straight to Facebook's own file server (nothing passes through this site).
 * YouTube and Instagram do not allow this from a server, so for them the IT Wing adds the original file (Drive link or upload).
 */
class VideoSave
{
    private const FB_HELPER = 'https://facebook-video-downloader.fly.dev/app/main.php';

    public static function supports(?string $url): bool
    {
        return (Portal::platform($url)[1] ?? null) === 'facebook';
    }

    /** A direct file link for the video, or null. Cached for 30 minutes (Facebook's links expire after a few hours). */
    public static function fileUrl(string $url): ?string
    {
        if (! self::supports($url)) {
            return null;
        }

        return Cache::remember('vsave:'.md5($url), now()->addMinutes(30), function () use ($url) {
            try {
                $j = Http::asForm()->timeout(25)->post(self::FB_HELPER, ['url' => $url])->json();
            } catch (\Throwable $e) {
                report($e);

                return null;
            }
            $links = is_array($j['links'] ?? null) ? $j['links'] : [];
            $file = $links['Download High Quality'] ?? $links['Download Low Quality'] ?? null;
            // Accept only Facebook's own video servers.
            if (! is_string($file) || ! preg_match('~^https://[a-z0-9.-]+\.fbcdn\.net/~i', $file)) {
                return null;
            }

            return $file.(str_contains($file, '?') ? '&' : '?').'dl=1'; // dl=1: save the file instead of playing it
        }) ?: null;
    }
}
