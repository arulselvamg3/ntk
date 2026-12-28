<?php

use App\Models\Setting;

if (! function_exists('site_image')) {
    /** URL of an image set in Site Settings, or a bundled default from public/images. */
    function site_image(string $key, ?string $default = null): ?string
    {
        $path = Setting::get($key);

        return $path ? asset('storage/'.$path) : ($default ? asset('images/'.$default) : null);
    }
}

if (! function_exists('site_text')) {
    /** A Site Settings text in the visitor's language (`key_ta` for Tamil), with a fallback. */
    function site_text(string $key, ?string $default = null): ?string
    {
        $ta = app()->getLocale() === 'ta' ? Setting::get($key.'_ta') : null;

        return $ta ?: Setting::get($key, $default);
    }
}
