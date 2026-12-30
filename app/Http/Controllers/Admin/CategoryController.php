<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends AdminController
{
    public function index(Request $request)
    {
        return view('admin.categories.index', ['items' => Category::withCount('schemes')->orderBy('sort_order')
            ->when(trim((string) $request->q), fn ($w, $t) => $w->where('name', 'like', "%{$t}%"))
            ->paginate(20)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.categories.form', ['item' => new Category]);
    }

    public function store(Request $request)
    {
        Category::create($this->data($request));

        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', ['item' => $category]);
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->data($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return back()->with('success', 'Category deleted.');
    }

    private function data(Request $request, ?Category $c = null): array
    {
        $d = $request->validate([
            'name' => 'required|max:120', 'name_ta' => 'nullable|max:120', 'slug' => 'nullable|max:140',
            'icon' => 'nullable|in:'.implode(',', \App\Support\Icons::TOPICS), 'sort_order' => 'nullable|integer',
        ]);
        $d['slug'] = $this->uniqueSlug(Category::class, $d['slug'] ?? null, $d['name'], $c?->id);
        $d['sort_order'] = (int) ($d['sort_order'] ?? 0);

        return $d;
    }
}
