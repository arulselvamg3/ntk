<?php

namespace App\Http\Controllers\Admin;

use App\Models\Album;
use App\Models\GalleryImage;
use App\Models\Scheme;
use Illuminate\Http\Request;

class GalleryController extends AdminController
{
    public function index(Request $request)
    {
        $items = GalleryImage::with(['album', 'scheme'])
            ->when($request->album, fn ($q, $a) => $q->where('album_id', $a))
            ->latest()->paginate(30)->withQueryString();

        return view('admin.gallery.index', [
            'items' => $items,
            'albums' => Album::orderBy('title')->get(),
            'schemes' => Scheme::orderBy('title')->get(),
            'categories' => \App\Models\Category::orderBy('sort_order')->get(),
        ]);
    }

    /** Bulk upload: many photos at once into an album / scheme. */
    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array|max:30', 'images.*' => 'image|max:6144',
            'album_id' => 'nullable|exists:albums,id', 'scheme_id' => 'nullable|exists:schemes,id',
            'category_id' => 'nullable|exists:categories,id', 'caption' => 'nullable|max:255',
        ]);
        foreach ($request->file('images') as $file) {
            GalleryImage::create([
                'album_id' => $request->album_id, 'scheme_id' => $request->scheme_id, 'category_id' => $request->category_id,
                'caption' => $request->caption,
                'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'image' => $file->store('gallery', 'public'),
            ]);
        }

        return back()->with('success', count($request->file('images')).' photo(s) uploaded.');
    }

    public function edit(GalleryImage $gallery)
    {
        return view('admin.gallery.form', [
            'item' => $gallery, 'albums' => Album::orderBy('title')->get(), 'schemes' => Scheme::orderBy('title')->get(),
            'categories' => \App\Models\Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, GalleryImage $gallery)
    {
        $d = $request->validate([
            'title' => 'nullable|max:200', 'caption' => 'nullable|max:255', 'sort_order' => 'nullable|integer',
            'album_id' => 'nullable|exists:albums,id', 'scheme_id' => 'nullable|exists:schemes,id',
            'category_id' => 'nullable|exists:categories,id', 'image' => 'nullable|image|max:6144',
        ]);
        $d['image'] = $this->upload($request, 'image', 'gallery', $gallery->image);
        $d['sort_order'] = (int) ($d['sort_order'] ?? 0);
        $gallery->update($d);

        return redirect()->route('admin.gallery.index')->with('success', 'Photo updated.');
    }

    public function destroy(GalleryImage $gallery)
    {
        $this->deleteFiles($gallery, ['image']);
        $gallery->delete();

        return back()->with('success', 'Photo deleted.');
    }
}
