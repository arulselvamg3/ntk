<?php

namespace App\Http\Controllers;

/** The two installable apps: "NTK IT Wing" for cadres (/portal) and "NTK Admin" for staff (/admin). */
class PwaController extends Controller
{
    public function manifest(string $app)
    {
        $base = rtrim(url('/'), '/');
        $icons = fn (string $n) => [
            ['src' => asset("icons/$n-192.png"), 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => asset("icons/$n-512.png"), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => asset("icons/$n-maskable-512.png"), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
        ];

        $m = $app === 'admin' ? [
            'id' => $base.'/admin', 'name' => 'NTK Admin', 'short_name' => 'NTK Admin',
            'description' => 'Content manager for the NTK website and IT Wing portal',
            'start_url' => $base.'/admin?source=pwa', 'scope' => $base.'/admin',
            'display' => 'standalone', 'orientation' => 'any', 'background_color' => '#14161a', 'theme_color' => '#14161a',
            'icons' => $icons('admin'), 'lang' => 'en',
            'shortcuts' => [
                ['name' => 'Cadres', 'url' => $base.'/admin/cadres', 'icons' => [['src' => asset('icons/admin-192.png'), 'sizes' => '192x192']]],
                ['name' => 'Add a video', 'url' => $base.'/admin/resources/create', 'icons' => [['src' => asset('icons/admin-192.png'), 'sizes' => '192x192']]],
            ],
        ] : [
            'id' => $base.'/portal', 'name' => 'NTK IT Wing', 'short_name' => 'IT Wing',
            'description' => 'நாம் தமிழர் கட்சி தகவல் தொழில்நுட்பப் பாசறை: இன்றைய காணொளிகள், செய்திகள், உரையாடல்',
            'start_url' => $base.'/portal?source=pwa', 'scope' => $base.'/portal',
            'display' => 'standalone', 'orientation' => 'portrait', 'background_color' => '#ffffff', 'theme_color' => '#c8102e',
            'icons' => $icons('portal'), 'lang' => 'ta',
            'shortcuts' => [
                ['name' => 'காணொளிகள்', 'url' => $base.'/portal/library/calendar', 'icons' => [['src' => asset('icons/portal-192.png'), 'sizes' => '192x192']]],
                ['name' => 'செய்திகள்', 'url' => $base.'/portal/updates', 'icons' => [['src' => asset('icons/portal-192.png'), 'sizes' => '192x192']]],
            ],
        ];

        return response()->json($m, 200, ['Content-Type' => 'application/manifest+json', 'Cache-Control' => 'public, max-age=3600'],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
