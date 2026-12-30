<?php

namespace App\Http\Controllers\Admin;

use App\Models\Leader;
use Illuminate\Http\Request;

class LeaderController extends AdminController
{
    public function index(Request $request)
    {
        return view('admin.leaders.index', ['items' => Leader::orderBy('sort_order')
            ->when(trim((string) $request->q), fn ($w, $t) => $w->where('name', 'like', "%{$t}%"))
            ->paginate(20)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.leaders.form', ['item' => new Leader(['is_published' => true])]);
    }

    public function store(Request $request)
    {
        Leader::create($this->data($request));

        return redirect()->route('admin.leaders.index')->with('success', 'Leader added.');
    }

    public function edit(Leader $leader)
    {
        return view('admin.leaders.form', ['item' => $leader]);
    }

    public function update(Request $request, Leader $leader)
    {
        $leader->update($this->data($request, $leader));

        return redirect()->route('admin.leaders.index')->with('success', 'Leader updated.');
    }

    public function destroy(Leader $leader)
    {
        $this->deleteFiles($leader, ['photo']);
        $leader->delete();

        return back()->with('success', 'Leader removed.');
    }

    private function data(Request $request, ?Leader $l = null): array
    {
        $d = $request->validate([
            'name' => 'required|max:120', 'name_ta' => 'nullable|max:120', 'designation' => 'required|max:150',
            'region' => 'nullable|max:120', 'bio' => 'nullable|max:3000',
            'designation_ta' => 'nullable|max:150', 'bio_ta' => 'nullable|max:3000', 'quote' => 'nullable|max:255', 'phone' => 'nullable|max:20',
            'email' => 'nullable|email|max:150', 'sort_order' => 'nullable|integer', 'photo' => 'nullable|image|max:4096',
        ]);
        $d['photo'] = $this->upload($request, 'photo', 'leaders', $l?->photo);
        $d['is_published'] = $request->boolean('is_published');
        $d['sort_order'] = (int) ($d['sort_order'] ?? 0);

        return $d;
    }
}
