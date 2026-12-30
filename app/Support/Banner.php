<?php

namespace App\Support;

use App\Models\Setting;

/** The home page banner's background video and how it is framed (Admin → Home banner). */
class Banner
{
    public const ANCHORS = [
        'left top' => 'Top left', 'center top' => 'Top', 'right top' => 'Top right',
        'left center' => 'Left', 'center center' => 'Middle', 'right center' => 'Right',
        'left bottom' => 'Bottom left', 'center bottom' => 'Bottom', 'right bottom' => 'Bottom right',
    ];

    /** null when there is no video or it is switched off. */
    public static function get(): ?array
    {
        $video = Setting::get('banner_video');
        if (! $video || Setting::get('banner_on', '1') !== '1') {
            return null;
        }
        $anchor = Setting::get('banner_anchor', 'center top');

        return [
            'video' => asset('storage/'.$video),
            'poster' => ($p = Setting::get('banner_poster')) ? asset('storage/'.$p) : null,
            'zoom' => max(100, min(150, (int) Setting::get('banner_zoom', '128'))) / 100,
            'anchor' => array_key_exists($anchor, self::ANCHORS) ? $anchor : 'center top',
            'focus' => max(0, min(100, (int) Setting::get('banner_focus_m', '70'))),
            'dark' => max(0, min(90, (int) Setting::get('banner_dark', '55'))) / 100,
        ];
    }

    /** CSS variables for the video element. */
    public static function style(array $b): string
    {
        return sprintf('--bz:%s;--bo:%s;--bf:%d%%;--bd:%s', $b['zoom'], $b['anchor'], $b['focus'], $b['dark']);
    }
}
