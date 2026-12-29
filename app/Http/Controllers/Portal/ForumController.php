<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Cadre;
use App\Models\ForumBoard;
use App\Models\ForumFlag;
use App\Models\ForumLike;
use App\Models\ForumReply;
use App\Models\ForumThread;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Discussion forum: cadres share links to the reels and shorts they published, ask for feedback,
 * swap ideas and support each other. Moderators (portal level "moderator") pin, lock and hide.
 */
class ForumController extends Controller
{
    private function me(): Cadre
    {
        return auth('cadre')->user();
    }

    public function index(Request $request)
    {
        $me = $this->me();
        $threads = ForumThread::with(['cadre', 'board'])
            ->when(! $me->isModerator(), fn ($q) => $q->visible())
            ->when($request->boolean('mine'), fn ($q) => $q->where('cadre_id', $me->id))
            ->ordered()->paginate(20)->withQueryString();

        return view('portal.forum.index', [
            'boards' => ForumBoard::withCount(['threads' => fn ($q) => $q->visible()])->orderBy('sort_order')->get(),
            'threads' => $threads,
            'board' => null,
        ]);
    }

    public function board(ForumBoard $board)
    {
        $threads = $board->threads()->with(['cadre', 'board'])
            ->when(! $this->me()->isModerator(), fn ($q) => $q->visible())
            ->ordered()->paginate(20);

        return view('portal.forum.index', [
            'boards' => ForumBoard::withCount(['threads' => fn ($q) => $q->visible()])->orderBy('sort_order')->get(),
            'threads' => $threads,
            'board' => $board,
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

        return redirect()->route('portal.forum.thread', $thread)->with('success', __('Posted. Thank you for sharing!'));
    }

    public function thread(ForumThread $thread)
    {
        $me = $this->me();
        abort_if($thread->is_hidden && ! $me->isModerator() && $thread->cadre_id !== $me->id, 404);

        $replies = $thread->replies()->with('cadre')
            ->when(! $me->isModerator(), fn ($q) => $q->where(fn ($w) => $w->where('is_hidden', false)->orWhere('cadre_id', $me->id)))
            ->oldest()->get();

        $liked = ForumLike::where('cadre_id', $me->id)->where(fn ($q) => $q
            ->where(fn ($w) => $w->where('likeable_type', ForumThread::class)->where('likeable_id', $thread->id))
            ->orWhere(fn ($w) => $w->where('likeable_type', ForumReply::class)->whereIn('likeable_id', $replies->pluck('id'))))
            ->get()->map(fn ($l) => ($l->likeable_type === ForumThread::class ? 't' : 'r').$l->likeable_id)->all();

        return view('portal.forum.thread', [
            'thread' => $thread->load(['cadre', 'board', 'resource']),
            'replies' => $replies,
            'liked' => $liked,
        ]);
    }

    public function reply(Request $request, ForumThread $thread)
    {
        $me = $this->me();
        abort_if($thread->is_hidden && ! $me->isModerator(), 404);
        if ($thread->is_locked && ! $me->isModerator()) {
            return back()->withErrors(['body' => __('This discussion is closed for new replies.')]);
        }

        $d = $request->validate(['body' => 'required|string|min:2|max:3000']);
        $thread->replies()->create(['cadre_id' => $me->id, 'body' => $d['body']]);
        $thread->touchActivity();

        return redirect()->to(route('portal.forum.thread', $thread).'#replies-end');
    }

    /** Toggle "support" on a thread or reply. */
    public function like(Request $request, string $type, int $id)
    {
        $model = $this->target($type, $id);
        $me = $this->me();

        DB::transaction(function () use ($model, $me) {
            $existing = $model->likes()->where('cadre_id', $me->id)->first();
            $existing ? $existing->delete() : $model->likes()->create(['cadre_id' => $me->id]);
            $model->forceFill(['like_count' => $model->likes()->count()])->save();
        });

        if ($request->expectsJson()) {
            return response()->json(['count' => $model->like_count, 'liked' => $model->likes()->where('cadre_id', $me->id)->exists()]);
        }

        return back();
    }

    public function flag(Request $request, string $type, int $id)
    {
        $model = $this->target($type, $id);
        $d = $request->validate(['reason' => 'required|string|min:3|max:300']);

        ForumFlag::firstOrCreate(
            ['cadre_id' => $this->me()->id, 'flaggable_type' => $model::class, 'flaggable_id' => $model->id, 'resolved_at' => null],
            ['reason' => $d['reason']]
        );

        return back()->with('success', __('Thank you. A moderator will look at it.'));
    }

    /** Authors can remove their own posts; moderators can remove any. */
    public function destroy(string $type, int $id)
    {
        $model = $this->target($type, $id);
        $me = $this->me();
        abort_unless($model->cadre_id === $me->id || $me->isModerator(), 403);

        if ($model instanceof ForumThread) {
            $model->delete();

            return redirect()->route('portal.forum')->with('success', __('Removed.'));
        }

        $thread = $model->thread;
        $model->delete();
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
