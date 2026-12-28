<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends AdminController
{
    public const TEXT_KEYS = [
        'site_name', 'site_name_ta', 'tagline', 'tagline_ta', 'hero_title', 'hero_title_ta',
        'hero_subtitle', 'hero_subtitle_ta', 'about_short', 'about_short_ta', 'symbol_name', 'symbol_name_ta',
        'footer_text_ta', 'address', 'phone', 'email',
        'facebook', 'twitter', 'instagram', 'youtube', 'whatsapp', 'footer_text',
    ];

    public const IMAGE_KEYS = ['logo', 'symbol'];

    public function edit()
    {
        return view('admin.settings', ['s' => Setting::all_cached()]);
    }

    public function update(Request $request)
    {
        $request->validate(array_fill_keys(self::IMAGE_KEYS, 'nullable|image|max:4096') + [
            'email' => 'nullable|email', 'facebook' => 'nullable|url', 'twitter' => 'nullable|url',
            'instagram' => 'nullable|url', 'youtube' => 'nullable|url',
        ]);

        $values = $request->only(self::TEXT_KEYS);
        foreach (self::IMAGE_KEYS as $key) {
            $values[$key] = $this->upload($request, $key, 'settings', Setting::get($key));
        }
        Setting::put($values);

        return back()->with('success', 'Settings saved.');
    }
}
