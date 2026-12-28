<?php

namespace App\Support;

/** Groups of people a scheme helps — shown as picture badges so anyone can see "this is for me". */
class Audience
{
    public const ALL = [
        'farmers' => ['Farmers', 'உழவர்கள்', 'plough'],
        'women' => ['Women', 'பெண்கள்', 'women'],
        'students' => ['Students', 'மாணவர்கள்', 'book'],
        'youth' => ['Youth', 'இளைஞர்கள்', 'youth'],
        'workers' => ['Workers', 'தொழிலாளர்கள்', 'worker'],
        'elderly' => ['Elders', 'முதியோர்', 'elder'],
        'fishers' => ['Fishers', 'மீனவர்கள்', 'fish'],
        'families' => ['Every family', 'ஒவ்வொரு குடும்பமும்', 'family'],
    ];

    public static function label(string $key): string
    {
        $a = self::ALL[$key] ?? null;

        return $a ? (app()->getLocale() === 'ta' ? $a[1] : $a[0]) : $key;
    }

    public static function icon(string $key): string
    {
        return self::ALL[$key][2] ?? 'family';
    }

    public static function parse(?string $csv): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $csv)), fn ($k) => isset(self::ALL[$k])));
    }
}
