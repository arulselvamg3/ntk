<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use App\Support\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Admin → Home banner: the background video of the home page and how it is framed. */
class BannerController extends AdminController
{
    public function index()
    {
        return view('admin.banner', ['s' => Setting::all_cached(), 'maxMb' => $this->maxMb()]);
    }

    public function update(Request $request)
    {
        $maxKb = $this->maxMb() * 1024;
        $request->validate([
            'video' => "nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:$maxKb",
            'poster' => 'nullable|image|max:4096',
            'zoom' => 'required|integer|min:100|max:150',
            'anchor' => ['required', Rule::in(array_keys(Banner::ANCHORS))],
            'focus_m' => 'required|integer|min:0|max:100',
            'dark' => 'required|integer|min:0|max:90',
        ], ['video.max' => "The video is larger than this server allows ({$this->maxMb()} MB). Make it shorter or smaller.",
            'video.mimetypes' => 'Upload an MP4 or WebM video.']);

        $old = Setting::get('banner_video');
        $video = $old;
        if ($request->boolean('remove_video') && $old) {
            Storage::disk('public')->delete($old);
            $video = null;
        }
        if ($request->hasFile('video')) {
            if ($old) {
                Storage::disk('public')->delete($old);
            }
            $video = $request->file('video')->store('banner', 'public');
        }

        Setting::put([
            'banner_video' => $video,
            'banner_poster' => $this->upload($request, 'poster', 'banner', Setting::get('banner_poster')),
            'banner_on' => $request->boolean('on') ? '1' : '0',
            'banner_zoom' => (string) $request->integer('zoom'),
            'banner_anchor' => $request->input('anchor'),
            'banner_focus_m' => (string) $request->integer('focus_m'),
            'banner_dark' => (string) $request->integer('dark'),
        ]);

        return back()->with('success', 'Home banner saved.');
    }

    /** The smaller of PHP's upload limits, in MB. */
    private function maxMb(): int
    {
        $toMb = function ($v) {
            $v = trim((string) $v);
            $n = (float) $v;

            return match (strtolower(substr($v, -1))) { 'g' => $n * 1024, 'k' => $n / 1024, 'm' => $n, default => $n / 1048576 };
        };

        return max(1, (int) floor(min($toMb(ini_get('upload_max_filesize')), $toMb(ini_get('post_max_size')))));
    }
}
