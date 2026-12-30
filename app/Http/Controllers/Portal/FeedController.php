<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ForumThread;
use App\Models\Resource;
use Illuminate\Http\Request;

/** The Feed: reels and posts cadres published (each with its link), newest first. */
class FeedController extends Controller
{
    public function index(Request $request)
    {
        $me = auth('cadre')->user();
        $show = in_array($request->show, ['today', 'mine'], true) ? $request->show : null;
        $resource = $request->video ? Resource::for($me)->where('slug', $request->video)->first() : null;

        $items = ForumThread::community()->visible()->whereNotNull('cadre_id')->whereNotNull('link_url')
            ->with(['cadre', 'resource'])
            ->when($show === 'today', fn ($q) => $q->where('created_at', '>=', now()->startOfDay()))
            ->when($show === 'mine', fn ($q) => $q->where('cadre_id', $me->id))
            ->when($resource, fn ($q) => $q->where('resource_id', $resource->id))
            ->tap(fn ($q) => \App\Support\ListFilter::threads($q, $request))
            ->latest()->paginate(18)->withQueryString();

        return view('portal.feed', [
            'items' => $items, 'show' => $show, 'video' => $resource,
            'todayCount' => ForumThread::community()->visible()->whereNotNull('cadre_id')->whereNotNull('link_url')->where('created_at', '>=', now()->startOfDay())->count(),
            'todayCadres' => ForumThread::community()->visible()->whereNotNull('link_url')->where('created_at', '>=', now()->startOfDay())->distinct()->count('cadre_id'),
        ]);
    }
}
