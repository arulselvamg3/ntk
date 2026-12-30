<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends AdminController
{
    public function index(Request $request)
    {
        return view('admin.pages.index', ['items' => Page::orderBy('menu_order')->orderBy('title')
            ->when(trim((string) $request->q), fn ($w, $t) => $w->where('title', 'like', "%{$t}%"))
            ->paginate(20)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.pages.form', ['item' => new Page(['is_published' => true])]);
    }

    public function store(Request $request)
    {
        Page::create($this->data($request));

        return redirect()->route('admin.pages.index')->with('success', 'Page created.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', ['item' => $page]);
    }

    public function update(Request $request, Page $page)
    {
        $page->update($this->data($request, $page));

        return redirect()->route('admin.pages.index')->with('success', 'Page updated.');
    }

    public function destroy(Page $page)
    {
        $this->deleteFiles($page, ['banner']);
        $page->delete();

        return back()->with('success', 'Page deleted.');
    }

    private function data(Request $request, ?Page $p = null): array
    {
        $d = $request->validate([
            'title' => 'required|max:200', 'slug' => 'nullable|max:220', 'content' => 'nullable',
            'title_ta' => 'nullable|max:200', 'content_ta' => 'nullable',
            'meta_description' => 'nullable|max:255', 'menu_order' => 'nullable|integer',
            'banner' => 'nullable|image|max:4096',
        ]);
        $d['slug'] = $this->uniqueSlug(Page::class, $d['slug'] ?? null, $d['title'], $p?->id);
        $d['banner'] = $this->upload($request, 'banner', 'pages', $p?->banner);
        $d['show_in_menu'] = $request->boolean('show_in_menu');
        $d['is_published'] = $request->boolean('is_published');
        $d['menu_order'] = (int) ($d['menu_order'] ?? 0);

        return $d;
    }
}
