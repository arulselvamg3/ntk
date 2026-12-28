<?php

namespace App\Support;

class YouTube
{
    /** Extract the 11-char video id from any common YouTube URL format. */
    public static function id(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }
        return preg_match('~^[A-Za-z0-9_-]{11}$~', $url) ? $url : null;
    }

    public static function embed(?string $url): ?string
    {
        $id = self::id($url);
        return $id ? "https://www.youtube-nocookie.com/embed/{$id}?rel=0" : null;
    }

    public static function thumb(?string $url): ?string
    {
        $id = self::id($url);
        return $id ? "https://i.ytimg.com/vi/{$id}/hqdefault.jpg" : null;
    }
}
