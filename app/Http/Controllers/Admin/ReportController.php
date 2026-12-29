<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cadre;
use App\Models\ForumReply;
use App\Models\ForumThread;
use App\Models\Resource;
use App\Models\ResourceDownload;
use App\Models\Suggestion;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Portal reports: how many cadres, where they are, what they download and how active the forum is. */
class ReportController extends Controller
{
    public function index(Request $request)
    {
        $days = in_array((int) $request->days, [7, 30, 90, 365], true) ? (int) $request->days : 30;
        $since = now()->subDays($days)->startOfDay();

        $byStatus = Cadre::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');
        $byLevel = Cadre::where('status', 'verified')->selectRaw('level, count(*) c')->groupBy('level')->pluck('c', 'level');

        // Activity per day for the chosen period (registrations, posts, downloads).
        $series = [];
        foreach ([
            'Registrations' => Cadre::query(),
            'Forum posts' => ForumThread::query(),
            'Replies' => ForumReply::query(),
            'Downloads' => ResourceDownload::query(),
        ] as $label => $q) {
            $series[$label] = $q->where('created_at', '>=', $since)
                ->selectRaw('DATE(created_at) d, count(*) c')->groupBy('d')->pluck('c', 'd');
        }

        return view('admin.reports.index', [
            'days' => $days,
            'since' => $since,
            'byStatus' => $byStatus,
            'byLevel' => $byLevel,
            'totals' => [
                'Cadres' => Cadre::count(),
                'Verified' => $byStatus['verified'] ?? 0,
                'Waiting' => $byStatus['pending'] ?? 0,
                'Active ('.$days.' days)' => Cadre::where('last_login_at', '>=', $since)->count(),
                'Resources' => Resource::count(),
                'Downloads ('.$days.' days)' => ResourceDownload::where('created_at', '>=', $since)->count(),
                'Discussions ('.$days.' days)' => ForumThread::where('created_at', '>=', $since)->count(),
                'Open suggestions' => Suggestion::whereIn('status', ['new', 'reviewing'])->count(),
            ],
            'series' => $series,
            'districts' => Cadre::where('status', 'verified')->selectRaw("COALESCE(NULLIF(district, ''), 'Not given') district, count(*) c")
                ->groupBy('district')->orderByDesc('c')->get(),
            'topResources' => Resource::withCount(['downloads' => fn ($q) => $q->where('created_at', '>=', $since)])
                ->orderByDesc('downloads_count')->orderByDesc('download_count')->take(10)->get(),
            'topContributors' => Cadre::where('status', 'verified')
                ->where(fn ($q) => $q->whereHas('threads', fn ($t) => $t->where('created_at', '>=', $since))
                    ->orWhereHas('replies', fn ($r) => $r->where('created_at', '>=', $since)))
                ->withCount(['threads' => fn ($q) => $q->where('created_at', '>=', $since), 'replies' => fn ($q) => $q->where('created_at', '>=', $since)])
                ->get()->map(fn ($c) => tap($c, fn ($c) => $c->score = $c->threads_count * 3 + $c->replies_count))
                ->sortByDesc('score')->take(10)->values(),
            'sharedLinks' => ForumThread::whereNotNull('link_url')->where('created_at', '>=', $since)->get(['link_url'])
                ->countBy(fn ($t) => Portal::platform($t->link_url)[0] ?? 'Link')->sortDesc(),
            'suggestionsByTopic' => Suggestion::where('created_at', '>=', $since)->selectRaw('topic, count(*) c')->groupBy('topic')->pluck('c', 'topic'),
        ]);
    }
}
