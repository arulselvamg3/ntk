<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ForumThread;
use App\Models\Resource;
use Illuminate\Http\Request;

/** The Feed: reels and posts cadres published (each with its link), grouped by the IT Wing video they were made from. */
class FeedController extends Controller
{
    /** Reels shown under each source video before "See all". */
    private const PER_GROUP = 10;

    public function index(Request $request)
    {
        $me = auth('cadre')->user();
        $show = in_array($request->show, ['today', 'mine'], true) ? $request->show : null;
        $resource = $request->video ? Resource::for($me)->where('slug', $request->video)->first() : null;

        // Every reel/post that matches the chips and filters.
        $base = fn () => ForumThread::community()->visible()->whereNotNull('cadre_id')->whereNotNull('link_url')
            ->when($show === 'today', fn ($q) => $q->where('created_at', '>=', now()->startOfDay()))
            ->when($show === 'mine', fn ($q) => $q->where('cadre_id', $me->id))
            ->when($resource, fn ($q) => $q->where('resource_id', $resource->id))
            ->tap(fn ($q) => \App\Support\ListFilter::threads($q, $request));

        if ($resource) {
            // One source video: all its reels, page by page.
            $items = $base()->with(['cadre', 'resource'])->latest()->paginate(24)->withQueryString();
            $groups = collect([['video' => $resource, 'reels' => $items->getCollection(), 'total' => $items->total()]]);
            $pager = $items;
        } else {
            // Grouped by the IT Wing video they were made from; the video with the newest reel first. 6 videos a page.
            $pager = $base()->selectRaw('resource_id, max(created_at) as last_at, count(*) as n')
                ->groupBy('resource_id')->orderByDesc('last_at')->paginate(6)->withQueryString();
            $ids = collect($pager->items())->pluck('resource_id');
            $reels = $base()->with(['cadre', 'resource'])
                ->where(fn ($q) => $q->whereIn('resource_id', $ids->filter()->all())->when($ids->contains(null), fn ($w) => $w->orWhereNull('resource_id')))
                ->latest()->get()->groupBy(fn ($t) => (string) $t->resource_id);
            $videos = Resource::whereIn('id', $ids->filter()->all())->get()->keyBy('id');
            $groups = collect($pager->items())->map(fn ($g) => [
                'video' => $g->resource_id ? $videos[$g->resource_id] ?? null : null,
                'reels' => ($reels[(string) $g->resource_id] ?? collect())->take(self::PER_GROUP),
                'total' => (int) $g->n,
            ]);
        }

        return view('portal.feed', [
            'groups' => $groups, 'pager' => $pager, 'show' => $show, 'video' => $resource,
            'todayCount' => ForumThread::community()->visible()->whereNotNull('cadre_id')->whereNotNull('link_url')->where('created_at', '>=', now()->startOfDay())->count(),
            'todayCadres' => ForumThread::community()->visible()->whereNotNull('link_url')->where('created_at', '>=', now()->startOfDay())->distinct()->count('cadre_id'),
        ]);
    }
}
