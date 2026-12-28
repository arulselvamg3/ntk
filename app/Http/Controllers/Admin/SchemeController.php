<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Scheme;
use Illuminate\Http\Request;

class SchemeController extends AdminController
{
    public function index(Request $request)
    {
        $items = Scheme::with('category')
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->orderBy('sort_order')->latest()->paginate(20)->withQueryString();

        return view('admin.schemes.index', compact('items'));
    }

    public function create()
    {
        return view('admin.schemes.form', ['item' => new Scheme(['is_published' => true]), 'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function store(Request $request)
    {
        Scheme::create($this->data($request));

        return redirect()->route('admin.schemes.index')->with('success', 'Scheme created.');
    }

    public function edit(Scheme $scheme)
    {
        return view('admin.schemes.form', ['item' => $scheme, 'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function update(Request $request, Scheme $scheme)
    {
        $scheme->update($this->data($request, $scheme));

        return redirect()->route('admin.schemes.index')->with('success', 'Scheme updated.');
    }

    public function destroy(Scheme $scheme)
    {
        $this->deleteFiles($scheme, ['image', 'document', 'audio']);
        $scheme->delete();

        return back()->with('success', 'Scheme deleted.');
    }

    private function data(Request $request, ?Scheme $s = null): array
    {
        $d = $request->validate([
            'title' => 'required|max:200', 'title_ta' => 'nullable|max:200', 'slug' => 'nullable|max:220',
            'category_id' => 'nullable|exists:categories,id', 'summary' => 'nullable|max:1000',
            'body' => 'nullable', 'benefits' => 'nullable', 'video_url' => 'nullable|url|max:255',
            'summary_ta' => 'nullable|max:1000', 'body_ta' => 'nullable', 'benefits_ta' => 'nullable',
            'who' => 'nullable|array', 'who.*' => 'in:'.implode(',', array_keys(\App\Support\Audience::ALL)),
            'document' => 'nullable|file|mimes:pdf|max:20480', 'audio' => 'nullable|file|extensions:mp3,m4a,ogg,wav,aac|mimetypes:audio/mpeg,audio/mp3,audio/mp4,audio/x-m4a,audio/aac,audio/ogg,audio/wav,audio/x-wav,video/mp4,application/octet-stream|max:30720',
            'image' => 'nullable|image|max:4096', 'sort_order' => 'nullable|integer',
        ]);
        $d['slug'] = $this->uniqueSlug(Scheme::class, $d['slug'] ?? null, $d['title'], $s?->id);
        $d['image'] = $this->upload($request, 'image', 'schemes', $s?->image);
        $d['document'] = $this->upload($request, 'document', 'documents', $s?->document);
        $d['audio'] = $this->upload($request, 'audio', 'audio', $s?->audio);
        $d['who_benefits'] = implode(',', $d['who'] ?? []);
        unset($d['who']);
        $d['is_featured'] = $request->boolean('is_featured');
        $d['is_published'] = $request->boolean('is_published');
        $d['sort_order'] = (int) ($d['sort_order'] ?? 0);

        return $d;
    }
}
