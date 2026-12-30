<?php

namespace App\Http\Controllers\Admin;

use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends AdminController
{
    public function index(Request $request)
    {
        return view('admin.albums.index', ['items' => Album::withCount('images')->latest('event_date')
            ->when(trim((string) $request->q), fn ($w, $t) => $w->where('title', 'like', "%{$t}%"))
            ->paginate(20)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.albums.form', ['item' => new Album(['is_published' => true])]);
    }

    public function store(Request $request)
    {
        Album::create($this->data($request));

        return redirect()->route('admin.albums.index')->with('success', 'Album created.');
    }

    public function edit(Album $album)
    {
        return view('admin.albums.form', ['item' => $album]);
    }

    public function update(Request $request, Album $album)
    {
        $album->update($this->data($request, $album));

        return redirect()->route('admin.albums.index')->with('success', 'Album updated.');
    }

    public function destroy(Album $album)
    {
        $album->delete(); // photos stay in the gallery, unassigned

        return back()->with('success', 'Album deleted.');
    }

    private function data(Request $request, ?Album $a = null): array
    {
        $d = $request->validate([
            'title' => 'required|max:200', 'title_ta' => 'nullable|max:200', 'slug' => 'nullable|max:220',
            'description' => 'nullable|max:2000', 'event_date' => 'nullable|date',
        ]);
        $d['slug'] = $this->uniqueSlug(Album::class, $d['slug'] ?? null, $d['title'], $a?->id);
        $d['is_published'] = $request->boolean('is_published');

        return $d;
    }
}
