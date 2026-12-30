<?php

namespace App\Http\Controllers\Admin;

use App\Models\ForumBoard;
use App\Support\Icons;
use Illuminate\Http\Request;

/** Forum boards (sections) of the cadre discussion forum. */
class BoardController extends AdminController
{
    public function index(Request $request)
    {
        return view('admin.boards.index', ['items' => ForumBoard::withCount('threads')->orderBy('sort_order')
            ->when(trim((string) $request->q), fn ($w, $t) => $w->where('name', 'like', "%{$t}%"))
            ->paginate(20)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.boards.form', ['item' => new ForumBoard(['icon' => 'people', 'sort_order' => ForumBoard::max('sort_order') + 1])]);
    }

    public function store(Request $request)
    {
        ForumBoard::create($this->data($request));

        return redirect()->route('admin.boards.index')->with('success', 'Board added.');
    }

    public function edit(ForumBoard $board)
    {
        return view('admin.boards.form', ['item' => $board]);
    }

    public function update(Request $request, ForumBoard $board)
    {
        $board->update($this->data($request, $board));

        return redirect()->route('admin.boards.index')->with('success', 'Board updated.');
    }

    public function destroy(ForumBoard $board)
    {
        if ($board->threads()->exists()) {
            return back()->withErrors(['board' => 'This board still has discussions. Move or delete them first.']);
        }
        $board->delete();

        return back()->with('success', 'Board deleted.');
    }

    private function data(Request $request, ?ForumBoard $b = null): array
    {
        $d = $request->validate([
            'name' => 'required|max:120', 'name_ta' => 'nullable|max:120', 'slug' => 'nullable|max:140',
            'description' => 'nullable|max:255', 'description_ta' => 'nullable|max:255',
            'icon' => 'required|in:'.implode(',', Icons::names()),
            'sort_order' => 'nullable|integer|min:0|max:999',
        ]);
        $d['slug'] = $this->uniqueSlug(ForumBoard::class, $d['slug'] ?? null, $d['name'], $b?->id);
        $d['sort_order'] = (int) ($d['sort_order'] ?? 0);
        $d['wants_link'] = $request->boolean('wants_link');
        $d['is_locked'] = $request->boolean('is_locked');
        $d['is_official'] = $request->boolean('is_official');

        return $d;
    }
}
