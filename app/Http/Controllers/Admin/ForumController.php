<?php

namespace App\Http\Controllers\Admin;

use App\Models\ForumBoard;
use App\Models\ForumFlag;
use App\Models\ForumReply;
use App\Models\ForumThread;
use Illuminate\Http\Request;

/** Forum moderation from the CMS: flagged posts, pin / lock / hide, delete. */
class ForumController extends AdminController
{
    public function index(Request $request)
    {
        $view = in_array($request->view, ['flags', 'hidden'], true) ? $request->view : 'all';

        $threads = ForumThread::with(['cadre', 'user', 'board'])->withCount(['flags' => fn ($q) => $q->open()])
            ->when($view === 'hidden', fn ($q) => $q->where('is_hidden', true))
            ->when($request->board, fn ($q, $b) => $q->where('board_id', $b))
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest('last_activity_at')->paginate(25)->withQueryString();

        return view('admin.forum.index', [
            'view' => $view,
            'threads' => $threads,
            'flags' => $view === 'flags' ? ForumFlag::open()->with(['cadre', 'flaggable'])->latest()->paginate(25) : null,
            'openFlags' => ForumFlag::open()->count(),
            'boards' => ForumBoard::orderBy('sort_order')->get(),
        ]);
    }

    public function show(ForumThread $thread)
    {
        return view('admin.forum.show', [
            'thread' => $thread->load(['cadre', 'user', 'board', 'resource', 'flags' => fn ($q) => $q->open()->with('cadre')]),
            'replies' => $thread->replies()->with(['cadre', 'parent.cadre', 'flags' => fn ($q) => $q->open()->with('cadre')])->oldest()->get(),
        ]);
    }

    /** Pin / lock / hide a thread. */
    public function moderate(Request $request, ForumThread $thread)
    {
        $field = $request->validate(['field' => 'required|in:is_pinned,is_locked,is_hidden'])['field'];
        $thread->update([$field => ! $thread->{$field}]);
        if ($field === 'is_hidden') {
            $this->closeFlags(ForumThread::class, $thread->id);
        }

        return back()->with('success', 'Saved.');
    }

    /** Hide or show a reply. */
    public function moderateReply(ForumReply $reply)
    {
        $reply->update(['is_hidden' => ! $reply->is_hidden]);
        $reply->thread->touchActivity();
        $this->closeFlags(ForumReply::class, $reply->id);

        return back()->with('success', 'Saved.');
    }

    private function closeFlags(string $type, int $id): void
    {
        ForumFlag::open()->where('flaggable_type', $type)->where('flaggable_id', $id)
            ->update(['resolved_at' => now(), 'resolved_by' => auth()->id()]);
    }

    public function destroy(ForumThread $thread)
    {
        ForumFlag::where('flaggable_type', ForumThread::class)->where('flaggable_id', $thread->id)->delete();
        $thread->delete();

        return redirect()->route('admin.forum.index')->with('success', 'Discussion deleted.');
    }

    public function destroyReply(ForumReply $reply)
    {
        $thread = $reply->thread;
        ForumFlag::where('flaggable_type', ForumReply::class)->where('flaggable_id', $reply->id)->delete();
        $reply->delete();
        $thread->touchActivity();

        return back()->with('success', 'Reply deleted.');
    }

    /** Mark a flag as handled (no action needed, or already dealt with). */
    public function resolve(ForumFlag $flag)
    {
        $flag->update(['resolved_at' => now(), 'resolved_by' => auth()->id()]);

        return back()->with('success', 'Flag closed.');
    }
}
