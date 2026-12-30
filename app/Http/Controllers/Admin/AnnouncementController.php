<?php

namespace App\Http\Controllers\Admin;

use App\Models\Announcement;
use App\Models\Resource;
use Illuminate\Http\Request;

/** Notices from the IT Wing shown at the top of the cadre portal. */
class AnnouncementController extends AdminController
{
    public function index()
    {
        return view('admin.announcements.index', ['items' => Announcement::with('resource')->orderByDesc('is_pinned')->latest()->paginate(20)]);
    }

    public function create()
    {
        return view('admin.announcements.form', ['item' => new Announcement(['is_published' => true]), 'resources' => Resource::orderBy('title')->get(['id', 'title'])]);
    }

    public function store(Request $request)
    {
        $a = Announcement::create($this->data($request) + ['created_by' => auth()->id()]);
        if ($a->is_published) {
            \App\Support\Push::partyNews($a->title_ta ?: $a->title, route('portal.updates'));
        }

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement published.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.form', ['item' => $announcement, 'resources' => Resource::orderBy('title')->get(['id', 'title'])]);
    }

    public function update(Request $request, Announcement $announcement)
    {
        $announcement->update($this->data($request));

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Announcement deleted.');
    }

    private function data(Request $request): array
    {
        $d = $request->validate([
            'title' => 'required|max:200', 'title_ta' => 'nullable|max:200',
            'body' => 'nullable|max:5000', 'body_ta' => 'nullable|max:5000',
            'link_url' => 'nullable|url:http,https|max:255',
            'resource_id' => 'nullable|exists:resources,id',
        ]);
        $d['is_pinned'] = $request->boolean('is_pinned');
        $d['is_published'] = $request->boolean('is_published');

        return $d;
    }
}
