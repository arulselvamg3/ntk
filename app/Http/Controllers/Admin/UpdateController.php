<?php

namespace App\Http\Controllers\Admin;

use App\Models\ForumBoard;
use App\Models\ForumThread;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Official daily updates: posted by the IT Wing in the CMS, discussed by cadres in the portal comments. */
class UpdateController extends AdminController
{
    public function index()
    {
        return view('admin.updates.index', [
            'items' => ForumThread::official()->with(['user', 'board'])->orderByDesc('is_pinned')->latest()->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.updates.form', $this->formData(new ForumThread(['board_id' => $this->boards()->first()?->id])));
    }

    public function store(Request $request)
    {
        $thread = ForumThread::create($this->data($request) + ['user_id' => auth()->id(), 'last_activity_at' => now()]);
        if (! $thread->is_hidden) {
            \App\Support\Push::partyNews($thread->title, route('portal.forum.thread', $thread));
        }

        return redirect()->route('admin.updates.index')->with('success', 'Update posted: '.$thread->title);
    }

    public function edit(ForumThread $thread)
    {
        abort_unless($thread->board?->is_official, 404);

        return view('admin.updates.form', $this->formData($thread));
    }

    public function update(Request $request, ForumThread $thread)
    {
        abort_unless($thread->board?->is_official, 404);
        $thread->update($this->data($request, $thread));

        return redirect()->route('admin.updates.index')->with('success', 'Update saved.');
    }

    public function destroy(ForumThread $thread)
    {
        abort_unless($thread->board?->is_official, 404);
        $this->deleteFiles($thread, ['image']);
        $thread->delete();

        return back()->with('success', 'Update deleted.');
    }

    private function boards()
    {
        return ForumBoard::where('is_official', true)->orderBy('sort_order')->get();
    }

    private function formData(ForumThread $thread): array
    {
        return ['item' => $thread, 'boards' => $this->boards(), 'resources' => Resource::orderByDesc('clip_date')->get(['id', 'title'])];
    }

    private function data(Request $request, ?ForumThread $t = null): array
    {
        $d = $request->validate([
            'board_id' => ['required', Rule::exists('forum_boards', 'id')->where('is_official', true)],
            'title' => 'required|string|max:160',
            'body' => 'required|string|max:10000',
            'link_url' => 'nullable|url:http,https|max:255',
            'resource_id' => 'nullable|exists:resources,id',
            'image' => 'nullable|image|max:4096',
        ], ['board_id.required' => 'Create an official board first (Forum Boards → tick "Official updates").']);
        $d['image'] = $this->upload($request, 'image', 'updates', $t?->image);
        $d['is_pinned'] = $request->boolean('is_pinned');
        $d['is_locked'] = $request->boolean('is_locked');

        return $d;
    }
}
