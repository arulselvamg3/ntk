<?php

namespace App\Support;

/**
 * Hand-picked line icons (24×24, stroke based) used across the site.
 * Picture-first navigation helps people who find reading hard.
 */
class Icons
{
    public const PATHS = [
        // IT Wing portal
        'chat' => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1.1-4.6A8 8 0 1 1 21 12z"/><path d="M8.5 10.5h7M8.5 13.5h4.5"/>',
        'bulb' => '<path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.6 10.8c.7.6 1.1 1.4 1.1 2.2h5c0-.8.4-1.6 1.1-2.2A6 6 0 0 0 12 3z"/>',
        'flag' => '<path d="M5 21V4M5 4h11l-2 4 2 4H5"/>',
        'thumb' => '<path d="M7 11v9H4v-9h3z"/><path d="M7 11l4-8a2.5 2.5 0 0 1 2.5 2.5V9h5a2 2 0 0 1 2 2.3l-1.2 7A2 2 0 0 1 17.3 20H7"/>',
        'pinned' => '<path d="M9 4h6l-1 6 3 3H7l3-3-1-6z"/><path d="M12 13v8"/>',
        'lock' => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
        'eyeoff' => '<path d="M3 3l18 18"/><path d="M10.6 6.1A9.8 9.8 0 0 1 12 6c5 0 9 6 9 6a16 16 0 0 1-2.6 3.2M6.6 7.6A16 16 0 0 0 3 12s4 6 9 6a9 9 0 0 0 4.2-1"/><path d="M9.9 10a3 3 0 0 0 4.2 4.2"/>',
        'upload' => '<path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>',
        'film' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 4v16M17 4v16M3 9h4M3 15h4M17 9h4M17 15h4"/>',
        // navigation
        'home' => '<path d="M3 11.5 12 4l9 7.5"/><path d="M5.5 10v9.5h13V10"/><path d="M10 19.5v-5h4v5"/>',
        'scroll' => '<path d="M7 4h11a2 2 0 0 1 2 2v1h-4"/><path d="M16 7v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-1h10"/><path d="M7 4a2 2 0 0 0-2 2v11"/><path d="M9 9h4M9 12.5h4"/>',
        'play' => '<circle cx="12" cy="12" r="9"/><path d="m10 8.5 5.5 3.5-5.5 3.5z" fill="currentColor"/>',
        'image' => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.8"/><path d="m4 18 5.5-5 4 3.5L16 14l4 4"/>',
        'people' => '<circle cx="9" cy="8.5" r="3"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0"/><circle cx="17" cy="9.5" r="2.4"/><path d="M15.5 14.2A4.5 4.5 0 0 1 21 18.5"/>',
        'phone' => '<path d="M5 4h3.5l1.5 4-2 1.5a11 11 0 0 0 6.5 6.5l1.5-2 4 1.5V19a1.5 1.5 0 0 1-1.6 1.5A16 16 0 0 1 3.5 5.6 1.5 1.5 0 0 1 5 4z"/>',
        'hand' => '<path d="M8 13V6.5a1.5 1.5 0 0 1 3 0V12"/><path d="M11 11V5a1.5 1.5 0 0 1 3 0v6"/><path d="M14 11V6.5a1.5 1.5 0 0 1 3 0V14a6 6 0 0 1-6 6h-.5a6 6 0 0 1-5-2.7L3.8 14.5a1.5 1.5 0 0 1 2.4-1.8L8 15"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6"/><circle cx="12" cy="7.8" r=".6" fill="currentColor"/>',
        // topics
        'water' => '<path d="M12 3.5s6 6.6 6 11a6 6 0 0 1-12 0c0-4.4 6-11 6-11z"/><path d="M9.2 15a3 3 0 0 0 2.8 2.6"/>',
        'crop' => '<path d="M12 21V9"/><path d="M12 13c-3.5 0-5.5-2-6-5.5 3.5.3 5.6 2.2 6 5.5z"/><path d="M12 13c3.5 0 5.5-2 6-5.5-3.5.3-5.6 2.2-6 5.5z"/><path d="M12 9c-1.6-1.4-1.8-3.6 0-5.5 1.8 1.9 1.6 4.1 0 5.5z"/><path d="M7 21h10"/>',
        'plough' => '<path d="M4 20h16"/><path d="M6 20c0-4 2.5-7 6-8"/><path d="M12 12 19 5"/><path d="m16.5 4 3.5 3.5"/><path d="M12 12l2 4h-5"/>',
        'book' => '<path d="M12 6.5C10.3 5 7.8 4.5 4 4.5v13c3.8 0 6.3.5 8 2 1.7-1.5 4.2-2 8-2v-13c-3.8 0-6.3.5-8 2z"/><path d="M12 6.5v13"/>',
        'health' => '<path d="M12 20s-7.5-4.4-7.5-10A4.2 4.2 0 0 1 12 7.6 4.2 4.2 0 0 1 19.5 10c0 5.6-7.5 10-7.5 10z"/><path d="M12 10.5v5M9.5 13h5"/>',
        'govern' => '<path d="M3.5 9 12 4l8.5 5"/><path d="M5 9.5h14"/><path d="M6.5 10v7M10 10v7M14 10v7M17.5 10v7"/><path d="M4 20h16M5 17.5h14"/>',
        'factory' => '<path d="M3.5 20V10l5 3V10l5 3V6h3l1 14z"/><path d="M3.5 20h17"/><path d="M7 17h2M11.5 17h2"/>',
        'train' => '<rect x="6" y="3.5" width="12" height="13" rx="3"/><path d="M6 10h12"/><circle cx="9.5" cy="13.3" r=".9" fill="currentColor"/><circle cx="14.5" cy="13.3" r=".9" fill="currentColor"/><path d="m8.5 16.5-2 4M15.5 16.5l2 4M7.5 19h9"/>',
        'scale' => '<path d="M12 4v16M7 20h10"/><path d="M5 7h14"/><path d="m5 7-2.5 6a2.5 2.5 0 0 0 5 0z"/><path d="m19 7-2.5 6a2.5 2.5 0 0 0 5 0z"/>',
        'leaf' => '<path d="M5 19c0-8 5-13.5 14-14 .3 9-5 14-13 14z"/><path d="M5 19c3-4 6-6.5 9.5-8.5"/>',
        'language' => '<path d="M4 6h9M8.5 4v2c0 4-2 7-4.5 8.5"/><path d="M6 10c1 2 3 3.5 5.5 4.5"/><path d="m12 20 4-9 4 9M13.4 17h5.2"/>',
        // audience
        'women' => '<circle cx="12" cy="7" r="3.2"/><path d="M12 10.2c-3 0-5 2.4-5.5 6.3h11c-.5-3.9-2.5-6.3-5.5-6.3z"/><path d="M10 16.5V21M14 16.5V21"/>',
        'youth' => '<circle cx="12" cy="6.5" r="2.8"/><path d="M8 21v-6.5L6 12l3-2.5h6l3 2.5-2 2.5V21"/><path d="M12 13v8"/>',
        'worker' => '<path d="M6.5 10a5.5 5.5 0 0 1 11 0"/><path d="M5 10h14"/><path d="M12 4.5V7"/><path d="M7.5 12.5a4.5 4.5 0 0 0 9 0"/><path d="M5 21a7 7 0 0 1 14 0"/>',
        'elder' => '<circle cx="11" cy="6" r="2.6"/><path d="M8 21l1.5-7-1.5-3 3-2 3 2.5 1 4"/><path d="M17.5 13v8M15 13h2.5"/>',
        'fish' => '<path d="M3 12c3-4.5 8.5-5.5 13 0-4.5 5.5-10 4.5-13 0z"/><path d="m16 12 5-3.5v7z"/><circle cx="7.5" cy="11.2" r=".8" fill="currentColor"/>',
        'family' => '<circle cx="7.5" cy="6.5" r="2.4"/><circle cx="16.5" cy="6.5" r="2.4"/><circle cx="12" cy="12.5" r="1.9"/><path d="M3.5 20v-5.5a4 4 0 0 1 8 0"/><path d="M12.5 14.5a4 4 0 0 1 8 0V20"/><path d="M9.5 20v-2a2.5 2.5 0 0 1 5 0v2"/>',
        // actions
        'listen' => '<path d="M4 9.5h3.5L12 5.5v13l-4.5-4H4z"/><path d="M15.5 9a4 4 0 0 1 0 6"/><path d="M18 6.5a7.5 7.5 0 0 1 0 11"/>',
        'stop' => '<rect x="6.5" y="6.5" width="11" height="11" rx="2" fill="currentColor"/>',
        'read' => '<path d="M12 6.5C10.3 5 7.8 4.5 4 4.5v13c3.8 0 6.3.5 8 2 1.7-1.5 4.2-2 8-2v-13c-3.8 0-6.3.5-8 2z"/><path d="M7 9h2.5M7 12h2.5M14.5 9H17M14.5 12H17"/>',
        'download' => '<path d="M12 4v11"/><path d="m7.5 10.5 4.5 4.5 4.5-4.5"/><path d="M5 19.5h14"/>',
        'whatsapp' => '<path d="M4.5 19.5 5.6 16A8 8 0 1 1 8.4 18.6z"/><path d="M9.3 8.5c.2-.5.5-.6.9-.6h.5c.2 0 .3.1.4.3l.7 1.6c.1.2 0 .4-.1.5l-.5.6c-.1.1-.1.3 0 .4a6 6 0 0 0 2.6 2.4c.2.1.3.1.4 0l.6-.7c.1-.2.3-.2.5-.1l1.6.8c.2.1.3.2.3.4 0 .9-.6 1.6-1.6 1.7-1 .1-2.4-.3-4.1-1.8-1.7-1.5-2.5-3-2.6-3.9 0-.6.2-1.1.4-1.6z" fill="currentColor" stroke="none"/>',
        'share' => '<circle cx="17.5" cy="5.5" r="2.5"/><circle cx="6.5" cy="12" r="2.5"/><circle cx="17.5" cy="18.5" r="2.5"/><path d="m8.7 10.8 6.6-4M8.7 13.2l6.6 4"/>',
        'arrow' => '<path d="M5 12h14"/><path d="m13.5 6.5 5.5 5.5-5.5 5.5"/>',
        'back' => '<path d="M19 12H5"/><path d="M10.5 6.5 5 12l5.5 5.5"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h10"/>',
        'textsize' => '<path d="M3.5 18 8 6l4.5 12M5.2 14h5.6"/><path d="M14 18l3-8 3 8M15 15.5h4"/>',
        'search' => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
        'pin' => '<path d="M12 21s-6.5-6-6.5-11a6.5 6.5 0 0 1 13 0c0 5-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
        'bell' => '<path d="M6 16V11a6 6 0 0 1 12 0v5l1.5 2h-15z"/><path d="M10 20.5a2 2 0 0 0 4 0"/>',
        'install' => '<rect x="6.5" y="2.5" width="11" height="19" rx="2"/><path d="M12 7v7M9 11l3 3 3-3M10.5 18.5h3"/>',
        'mail' => '<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="m4 7 8 6 8-6"/>',
        // admin
        'grid' => '<rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/>',
        'folder' => '<path d="M3.5 7.5a2 2 0 0 1 2-2h4l2 2.5h7a2 2 0 0 1 2 2v7.5a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2z"/>',
        'tag' => '<path d="M4 12.5V5a1 1 0 0 1 1-1h7.5l7.5 7.5-8.5 8.5z"/><circle cx="8.5" cy="8.5" r="1.4"/>',
        'shield' => '<path d="M12 3.5 19 6v5.5c0 4.5-3 7.6-7 9-4-1.4-7-4.5-7-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'gear' => '<circle cx="12" cy="12" r="3"/><path d="M12 3v2.2M12 18.8V21M4.2 7.5l1.9 1.1M17.9 15.4l1.9 1.1M4.2 16.5l1.9-1.1M17.9 8.6l1.9-1.1"/><circle cx="12" cy="12" r="6.5"/>',
        'key' => '<circle cx="8" cy="14" r="3.5"/><path d="m10.5 11.5 8-8M16 6l2.5 2.5M14 8l2 2"/>',
        'down' => '<path d="m6 9.5 6 6 6-6"/>',
        'user' => '<circle cx="12" cy="8.5" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/>',
        'logout' => '<path d="M14 4.5H6.5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2H14"/><path d="M10 12h10M16.5 8.5 20 12l-3.5 3.5"/>',
        'external' => '<path d="M14 4.5h5.5V10M19.5 4.5 11 13"/><path d="M18 14v4a2 2 0 0 1-2 2H6.5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2H10"/>',
        'calendar' => '<rect x="4" y="5.5" width="16" height="14.5" rx="2"/><path d="M4 10h16M8.5 3.5v4M15.5 3.5v4"/>',
        'mic' => '<rect x="9" y="3.5" width="6" height="11" rx="3"/><path d="M5.5 11.5a6.5 6.5 0 0 0 13 0"/><path d="M12 18v3"/>',
        'vote' => '<path d="M4 13.5h16V20H4z"/><path d="M8 13.5V5.5h8v8"/><path d="m10 9.5 1.6 1.6L14.5 8"/>',
        'quote' => '<path d="M6 17c-1.5-1-2-2.6-2-4.5C4 9.5 6 7 9 6.5V9c-1.6.5-2.5 1.7-2.5 3H9v5z" fill="currentColor" stroke="none"/><path d="M15 17c-1.5-1-2-2.6-2-4.5 0-3 2-5.5 5-6V9c-1.6.5-2.5 1.7-2.5 3H18v5z" fill="currentColor" stroke="none"/>',
        'facebook' => '<path d="M14 8h3V4h-3c-2.8 0-5 2.2-5 5v2H6v4h3v6h4v-6h3l1-4h-4V9c0-.6.4-1 1-1z" fill="currentColor" stroke="none"/>',
        'twitter' => '<path d="M17.7 3H21l-7.2 8.2L22 21h-6.6l-5.2-6.4L4.3 21H1l7.7-8.8L1 3h6.8l4.7 5.9L17.7 3zm-1.2 16h1.8L7.6 4.9H5.7L16.5 19z" fill="currentColor" stroke="none"/>',
        'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".9" fill="currentColor"/>',
        'youtube' => '<path d="M22 8.2a3 3 0 0 0-2.1-2.1C18 5.6 12 5.6 12 5.6s-6 0-7.9.5A3 3 0 0 0 2 8.2 31 31 0 0 0 1.6 12 31 31 0 0 0 2 15.8a3 3 0 0 0 2.1 2.1c1.9.5 7.9.5 7.9.5s6 0 7.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .4-3.8 31 31 0 0 0-.4-3.8zM10 15V9l5.2 3z" fill="currentColor" stroke="none"/>',
    ];

    /** Icons an admin can pick for a scheme category. */
    public const TOPICS = ['water', 'crop', 'plough', 'book', 'health', 'govern', 'factory', 'train', 'scale', 'leaf', 'language', 'women', 'youth', 'worker', 'elder', 'fish', 'family', 'home'];

    /** Every icon name (used to validate icon choices in the CMS). */
    public static function names(): array
    {
        return array_keys(self::PATHS);
    }

    public static function svg(?string $name, string $class = 'i'): string
    {
        $path = self::PATHS[$name] ?? self::PATHS['scroll'];

        return '<svg class="'.e($class).'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$path.'</svg>';
    }
}
