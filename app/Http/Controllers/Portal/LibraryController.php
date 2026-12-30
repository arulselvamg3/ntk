<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Cadre;
use App\Models\Category;
use App\Models\ForumBoard;
use App\Models\ForumThread;
use App\Models\Resource;
use App\Models\ResourceAction;
use App\Models\ResourceDownload;
use App\Support\Portal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Videos & files: browse by day, then for each item a 3-step task: open it, share it, post your own reel from it.
 * Every step is recorded once per cadre so the IT Wing can see who took part.
 */
class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $cadre = auth('cadre')->user();
        $kind = array_key_exists($request->kind, Portal::KINDS) ? $request->kind : null;
        $topic = $request->topic ? Category::where('slug', $request->topic)->first() : null;

        $items = Resource::for($cadre)->with('category')->withStats()
            ->when($kind, fn ($q) => $q->where('kind', $kind))
            ->when($topic, fn ($q) => $q->where('category_id', $topic->id))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")->orWhere('title_ta', 'like', "%{$s}%")))
            ->tap(fn ($q) => \App\Support\ListFilter::dateRange($q, $request, 'clip_date'))
            ->orderByDesc('clip_date')->latest()->paginate(18)->withQueryString();

        return view('portal.library.index', [
            'progress' => ResourceAction::progressFor($cadre, $items->pluck('id')),
            'items' => $items, 'kind' => $kind, 'topic' => $topic,
            'topics' => Category::orderBy('sort_order')->get(),
            'kindCounts' => Resource::for($cadre)->selectRaw('kind, count(*) c')->groupBy('kind')->pluck('c', 'kind'),
        ]);
    }

    /** Video calendar: a month of video clips by their date; pick a day to see that day's clips. */
    public function calendar(Request $request)
    {
        $cadre = auth('cadre')->user();
        $month = rescue(fn () => Carbon::createFromFormat('!Y-m', (string) $request->month), null, false) ?? now()->startOfMonth();
        $month = $month->startOfMonth();
        $kind = $request->kind === 'video' ? 'video' : null; // every type by default; "Videos" narrows it

        $clips = Resource::for($cadre)->with('category')->withStats()
            ->when($kind, fn ($q) => $q->where('kind', $kind))
            ->whereBetween('clip_date', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()])
            ->orderBy('clip_date')->latest()->get();
        $byDay = $clips->groupBy(fn ($r) => $r->clip_date->toDateString());

        // Selected day: the one asked for, else today (in this month), else the latest day with clips in that month.
        $day = rescue(fn () => Carbon::createFromFormat('!Y-m-d', (string) $request->day), null, false);
        if (! $day || ! $day->isSameMonth($month)) {
            $day = $month->isSameMonth(now()) ? now()->startOfDay()
                : ($byDay->keys()->last() ? Carbon::parse($byDay->keys()->last()) : $month->copy());
        }

        // Months that have clips, for quick jumping.
        $months = Resource::for($cadre)->when($kind, fn ($q) => $q->where('kind', $kind))->whereNotNull('clip_date')
            ->selectRaw("DATE_FORMAT(clip_date, '%Y-%m') m, count(*) c")->groupBy('m')->orderByDesc('m')->take(18)->pluck('c', 'm');

        return view('portal.library.calendar', [
            'progress' => ResourceAction::progressFor($cadre, $clips->pluck('id')),
            'month' => $month, 'day' => $day, 'byDay' => $byDay, 'kind' => $kind, 'months' => $months,
            'dayClips' => $day ? $byDay->get($day->toDateString(), collect()) : collect(),
        ]);
    }

    public function show(Resource $resource)
    {
        $cadre = auth('cadre')->user();
        abort_unless($resource->visibleTo($cadre), 404);
        $resource->load('category')->loadCount([
            'actions as cadres_count' => fn ($a) => $a->select(\Illuminate\Support\Facades\DB::raw('count(distinct cadre_id)')),
            'posts as posts_count' => fn ($p) => $p->where('is_hidden', false)->whereNotNull('cadre_id'),
        ]);

        return view('portal.library.show', [
            'item' => $resource,
            'done' => ResourceAction::progressFor($cadre, [$resource->id])[$resource->id] ?? [],
            'cadreTotal' => Cadre::where('status', 'verified')->count(),
            'related' => Resource::for($cadre)->where('id', '!=', $resource->id)
                ->where('category_id', $resource->category_id)->latest()->take(4)->get(),
            'shared' => ForumThread::visible()->with(['cadre', 'resource'])->where('resource_id', $resource->id)->whereNotNull('cadre_id')->latest()->take(6)->get(),
            'mine' => ForumThread::where('resource_id', $resource->id)->where('cadre_id', $cadre->id)->latest()->get(),
        ]);
    }

    /** Step 1: open the video / link (counted), then go there. */
    public function go(Resource $resource)
    {
        $cadre = auth('cadre')->user();
        abort_unless($resource->visibleTo($cadre) && $resource->external_url, 404);
        ResourceAction::record($resource, $cadre, 'open');

        return redirect()->away($resource->external_url);
    }

    /** Step 1: download the original file from its Drive link (counted as a download and as opened). */
    public function original(Resource $resource)
    {
        $cadre = auth('cadre')->user();
        abort_unless($resource->visibleTo($cadre) && $resource->download_url, 404);
        ResourceDownload::create(['resource_id' => $resource->id, 'cadre_id' => $cadre->id]);
        $resource->increment('download_count');
        ResourceAction::record($resource, $cadre, 'open');

        return redirect()->away($resource->download_url);
    }

    /** Step 1: download a video that is only on Facebook (no original added): straight from Facebook's file server. */
    public function save(Resource $resource)
    {
        $cadre = auth('cadre')->user();
        abort_unless($resource->visibleTo($cadre) && $resource->external_url, 404);
        $file = \App\Support\VideoSave::fileUrl($resource->external_url);
        if (! $file) {
            return back()->withErrors(['download' => __('This video cannot be downloaded right now. Tap "Open the video" and save it from the app, or try again later.')]);
        }
        ResourceDownload::create(['resource_id' => $resource->id, 'cadre_id' => $cadre->id]);
        $resource->increment('download_count');
        ResourceAction::record($resource, $cadre, 'open');

        return redirect()->away($file);
    }

    /** Step 2: share on an app (counted), then open that app's share screen. */
    public function share(Resource $resource, string $platform)
    {
        $cadre = auth('cadre')->user();
        abort_unless($resource->visibleTo($cadre) && $resource->external_url, 404);
        $url = ResourceAction::shareUrl($platform, $resource->external_url, $resource->tr('title'));
        abort_unless($url, 404);
        ResourceAction::record($resource, $cadre, 'share', $platform);

        return redirect()->away($url);
    }

    /** Step 2 from the page itself (copy link, phone's share sheet): just count it. */
    public function shared(Request $request, Resource $resource)
    {
        $cadre = auth('cadre')->user();
        abort_unless($resource->visibleTo($cadre), 404);
        $platform = in_array($request->platform, ['copy', 'phone'], true) ? $request->platform : 'copy';
        ResourceAction::record($resource, $cadre, 'share', $platform);

        return response()->json(['ok' => true]);
    }

    /** Step 3: the cadre pastes the link to the reel/post they made from this item. It goes to the Feed. */
    public function post(Request $request, Resource $resource)
    {
        $cadre = auth('cadre')->user();
        abort_unless($resource->visibleTo($cadre), 404);
        // one link (old form) or several rows: links[i][url], links[i][caption]
        if ($request->filled('link_url') && ! $request->has('links')) {
            $request->merge(['links' => [['url' => $request->link_url, 'caption' => $request->caption]]]);
        }
        $request->merge(['links' => collect((array) $request->input('links'))
            ->filter(fn ($l) => is_array($l) && filled($l['url'] ?? null))->values()->all()]);
        $d = $request->validate([
            'links' => 'required|array|min:1|max:10',
            'links.*.url' => 'required|url:http,https|max:255|distinct',
            'links.*.caption' => 'nullable|string|max:500',
        ], [
            'links.required' => __('Please paste the link to the reel or post you published.'),
            'links.*.url.url' => __('This does not look like a link. Copy it from the app and paste it here.'),
            'links.*.url.distinct' => __('The same link is there twice.'),
        ]);

        $board = ForumBoard::where('is_official', false)->where('wants_link', true)->orderBy('sort_order')->first()
            ?? ForumBoard::where('is_official', false)->orderBy('sort_order')->firstOrFail();
        $already = ForumThread::where('resource_id', $resource->id)->where('cadre_id', $cadre->id)->pluck('link_url')->all();
        $added = 0;
        foreach ($d['links'] as $l) {
            if (in_array($l['url'], $already, true)) {
                continue; // added before: don't post it twice
            }
            $caption = trim((string) ($l['caption'] ?? ''));
            ForumThread::create([
                'board_id' => $board->id, 'cadre_id' => $cadre->id, 'resource_id' => $resource->id,
                'title' => \Illuminate\Support\Str::limit($caption !== '' ? preg_replace('/\s+/', ' ', $caption) : $resource->tr('title'), 150, '…'),
                'body' => $caption !== '' ? $caption : __('Made from: :title', ['title' => $resource->tr('title')]),
                'link_url' => $l['url'], 'last_activity_at' => now(),
            ]);
            $added++;
        }
        ResourceAction::record($resource, $cadre, 'post');

        return redirect()->route('portal.library.show', $resource)->with('success', $added
            ? trans_choice(':count link added to the Feed. Thank you!|:count links added to the Feed. Thank you!', $added, ['count' => $added])
            : __('These links are already in the Feed.'));
    }

    /** Stream the private file (or send the cadre to the external link) and count the download. */
    public function download(Resource $resource)
    {
        $cadre = auth('cadre')->user();
        abort_unless($resource->visibleTo($cadre), 404);

        $hasFile = $resource->file_path && Storage::disk('local')->exists($resource->file_path);
        abort_unless($hasFile || $resource->external_url, 404);

        ResourceDownload::create(['resource_id' => $resource->id, 'cadre_id' => $cadre->id]);
        ResourceAction::record($resource, $cadre, 'open');
        $resource->increment('download_count');

        return $hasFile
            ? Storage::disk('local')->download($resource->file_path, $resource->file_name ?: basename($resource->file_path))
            : redirect()->away($resource->external_url);
    }
}
