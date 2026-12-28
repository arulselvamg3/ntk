<?php

namespace App\Http\Controllers\Admin;

use App\Models\Scheme;
use App\Models\Video;
use App\Support\YouTube;
use Illuminate\Http\Request;

class VideoController extends AdminController
{
    public function index(Request $request)
    {
        $items = Video::with('scheme')
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.videos.index', compact('items'));
    }

    public function create(Request $request)
    {
        $item = new Video(['is_published' => true, 'type' => $request->query('type', 'speech')]);

        return view('admin.videos.form', ['item' => $item, 'schemes' => Scheme::orderBy('title')->get(), 'categories' => \App\Models\Category::orderBy('sort_order')->get()]);
    }

    public function store(Request $request)
    {
        Video::create($this->data($request));

        return redirect()->route('admin.videos.index')->with('success', 'Video added.');
    }

    public function edit(Video $video)
    {
        return view('admin.videos.form', ['item' => $video, 'schemes' => Scheme::orderBy('title')->get(), 'categories' => \App\Models\Category::orderBy('sort_order')->get()]);
    }

    public function update(Request $request, Video $video)
    {
        $video->update($this->data($request, $video));

        return redirect()->route('admin.videos.index')->with('success', 'Video updated.');
    }

    public function destroy(Video $video)
    {
        $this->deleteFiles($video, ['thumbnail']);
        $video->delete();

        return back()->with('success', 'Video deleted.');
    }

    private function data(Request $request, ?Video $v = null): array
    {
        $d = $request->validate([
            'type' => 'required|in:explanation,speech', 'title' => 'required|max:200', 'title_ta' => 'nullable|max:200',
            'slug' => 'nullable|max:220', 'scheme_id' => 'nullable|exists:schemes,id', 'category_id' => 'nullable|exists:categories,id',
            'description_ta' => 'nullable', 'solutions_ta' => 'nullable', 'speaker' => 'nullable|max:120',
            'event' => 'nullable|max:200', 'recorded_on' => 'nullable|date',
            'youtube_url' => ['required', 'max:255', function ($attr, $value, $fail) {
                if (! YouTube::id($value)) {
                    $fail('Please enter a valid YouTube link.');
                }
            }],
            'thumbnail' => 'nullable|image|max:4096', 'description' => 'nullable', 'solutions' => 'nullable',
        ]);
        $d['slug'] = $this->uniqueSlug(Video::class, $d['slug'] ?? null, $d['title'], $v?->id);
        $d['thumbnail'] = $this->upload($request, 'thumbnail', 'videos', $v?->thumbnail);
        $d['is_featured'] = $request->boolean('is_featured');
        $d['is_published'] = $request->boolean('is_published');

        return $d;
    }
}
