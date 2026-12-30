<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Cadre;
use App\Models\ForumBoard;
use App\Models\ForumFlag;
use App\Models\ForumReply;
use App\Models\ForumThread;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Discussion forum. Two parts:
 *  - Community boards: cadres share links to the reels and shorts they published, ask for feedback and swap ideas.
 *  - Official updates: daily posts by the IT Wing (written in the CMS); cadres discuss them in the comments.
 * Comments are threaded: a comment can answer another comment.
 */
class ForumController extends Controller
{
    private function me(): Cadre
    {
        return auth('cadre')->user();
    }

    public function index(Request $request, ?ForumBoard $board = null)
    {
        $me = $this->me();
        abort_if($board?->is_official, 404);

        $threads = ForumThread::community()->with(['cadre', 'board'])
            ->when(! $me->isModerator(), fn ($q) => $q->visible())
            ->when($board, fn ($q) => $q->where('board_id', $board->id))
            ->when($request->boolean('mine'), fn ($q) => $q->where('cadre_id', $me->id))
            ->tap(fn ($q) => \App\Support\ListFilter::threads($q, $request))
            ->ordered()->paginate(15)->withQueryString();

        return view('portal.forum.index', [
            'boards' => ForumBoard::where('is_official', false)->withCount(['threads' => fn ($q) => $q->visible()])->orderBy('sort_order')->get(),
            'threads' => $threads,
            'board' => $board,
        ]);
    }

    public function board(Request $request, ForumBoard $board)
    {
        return $this->index($request, $board);
    }

    /** Official updates feed, newest first, grouped by day in the view. */
    public function updates(Request $request)
    {
        return view('portal.forum.updates', [
            'announcements' => \App\Models\Announcement::published()->with('resource')->orderByDesc('is_pinned')->latest()->take(4)->get(),
            'items' => ForumThread::official()->visible()->with(['user', 'board', 'resource'])
                ->when(trim((string) $request->q) !== '', fn ($q) => $q->where(fn ($w) => $w->where('title', 'like', '%'.trim($request->q).'%')->orWhere('body', 'like', '%'.trim($request->q).'%')))
                ->tap(fn ($q) => \App\Support\ListFilter::dateRange($q, $request))
                ->orderByDesc('is_pinned')->latest()->paginate(12)->withQueryString(),
        ]);
    }

    public function create(Request $request)
    {
        $me = $this->me();
        $boards = ForumBoard::orderBy('sort_order')->get()->filter(fn ($b) => $b->openTo($me))->values();
        abort_if($boards->isEmpty(), 404);

        return view('portal.forum.create', [
            'boards' => $boards,
            'selected' => $boards->firstWhere('slug', $request->board) ?? $boards->first(),
            'resources' => Resource::for($me)->orderBy('title')->get(['id', 'title', 'title_ta', 'kind']),
            'resourceId' => $request->integer('resource') ?: null,
        ]);
    }

    public function store(Request $request)
    {
        $me = $this->me();
        $board = ForumBoard::find($request->input('board_id'));
        abort_unless($board && $board->openTo($me), 403);

        $d = $request->validate([
            'board_id' => 'required|exists:forum_boards,id',
            'title' => 'required|string|min:4|max:160',
            'body' => 'required|string|min:5|max:5000',
            'link_url' => [$board->wants_link ? 'required' : 'nullable', 'url:http,https', 'max:255'],
            'resource_id' => ['nullable', Rule::exists('resources', 'id')->where('is_published', true)],
        ], ['link_url.required' => __('Please paste the link to the content you published.')]);

        if (! empty($d['resource_id']) && ! Resource::find($d['resource_id'])->visibleTo($me)) {
            $d['resource_id'] = null;
        }

        $thread = ForumThread::create($d + ['cadre_id' => $me->id, 'last_activity_at' => now()]);
        if ($thread->resource_id) {
            \App\Models\ResourceAction::record($thread->resource, $me, 'post');
        }

        return redirect()->route('portal.forum.thread', $thread)->with('success', __('Posted. Thank you for sharing!'));
    }

    public function thread(Request $request, ForumThread $thread)
    {
        $me = $this->me();
        abort_if($thread->is_hidden && ! $me->isModerator() && $thread->cadre_id !== $me->id, 404);

        $replies = $thread->replies()->with('cadre')->oldest()->get();

        return view('portal.forum.thread', [
            'thread' => $thread->load(['cadre', 'user', 'board', 'resource']),
            'tree' => $replies->groupBy(fn ($r) => $r->parent_id ?? 0), // parent id => its replies
            'count' => $replies->where('is_hidden', false)->whereNull('removed_at')->count(),
            'replyTo' => $request->integer('reply') ? $replies->firstWhere('id', $request->integer('reply')) : null,
        ]);
    }

    public function reply(Request $request, ForumThread $thread)
    {
        $me = $this->me();
        abort_if($thread->is_hidden && ! $me->isModerator(), 404);
        if ($thread->is_locked && ! $me->isModerator()) {
            return back()->withErrors(['body' => __('This discussion is closed for new replies.')]);
        }

        $d = $request->validate([
            'body' => 'required|string|min:2|max:3000',
            'parent_id' => ['nullable', 'integer', Rule::exists('forum_replies', 'id')->where('thread_id', $thread->id)],
        ]);
        $reply = $thread->replies()->create(['cadre_id' => $me->id, 'body' => $d['body'], 'parent_id' => $d['parent_id'] ?? null]);
        $thread->touchActivity();
        \App\Support\Push::reply($thread, $reply);

        return redirect()->to(route('portal.forum.thread', $thread).'#c'.$reply->id);
    }

    public function flag(Request $request, string $type, int $id)
    {
        $model = $this->target($type, $id);
        $d = $request->validate(['reason' => 'required|string|min:3|max:300']);

        ForumFlag::firstOrCreate(
            ['cadre_id' => $this->me()->id, 'flaggable_type' => $model::class, 'flaggable_id' => $model->id, 'resolved_at' => null],
            ['reason' => $d['reason']]
        );
        \App\Support\Push::staff('staff_flag', 'Reported by '.$this->me()->name, \Illuminate\Support\Str::limit($d['reason'], 160), route('admin.forum.index'));

        return back()->with('success', __('Thank you. A moderator will look at it.'));
    }

    /**
     * Authors can remove their own posts; moderators can remove any.
     * A comment that others have answered is blanked out ("removed") so the answers stay in place.
     */
    public function destroy(string $type, int $id)
    {
        $model = $this->target($type, $id);
        $me = $this->me();
        abort_unless(($model->cadre_id && $model->cadre_id === $me->id) || $me->isModerator(), 403);
        abort_if($model instanceof ForumThread && $model->user_id, 403); // official updates are managed in the CMS

        if ($model instanceof ForumThread) {
            $model->delete();

            return redirect()->route('portal.forum')->with('success', __('Removed.'));
        }

        $thread = $model->thread;
        $model->children()->exists() ? $model->update(['removed_at' => now()]) : $model->delete();
        $thread->touchActivity();

        return back()->with('success', __('Removed.'));
    }

    public function moderate(Request $request, ForumThread $thread)
    {
        abort_unless($this->me()->isModerator(), 403);
        $action = $request->validate(['action' => 'required|in:pin,unpin,lock,unlock,hide,unhide'])['action'];

        $thread->update(match ($action) {
            'pin' => ['is_pinned' => true], 'unpin' => ['is_pinned' => false],
            'lock' => ['is_locked' => true], 'unlock' => ['is_locked' => false],
            'hide' => ['is_hidden' => true], 'unhide' => ['is_hidden' => false],
        });

        return back()->with('success', __('Done.'));
    }

    public function hideReply(ForumReply $reply)
    {
        abort_unless($this->me()->isModerator(), 403);
        $reply->update(['is_hidden' => ! $reply->is_hidden]);
        $reply->thread->touchActivity();

        return back()->with('success', __('Done.'));
    }

    private function target(string $type, int $id): ForumThread|ForumReply
    {
        $model = $type === 'thread' ? ForumThread::findOrFail($id) : ForumReply::findOrFail($id);
        $thread = $model instanceof ForumReply ? $model->thread : $model;
        abort_if(($thread->is_hidden || $model->is_hidden) && ! $this->me()->isModerator() && $model->cadre_id !== $this->me()->id, 404);

        return $model;
    }
}
