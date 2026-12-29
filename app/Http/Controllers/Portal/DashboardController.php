<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ForumThread;
use App\Models\KbArticle;
use App\Models\Resource;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $cadre = auth('cadre')->user();

        return view('portal.dashboard', [
            'announcements' => Announcement::published()->with('resource')->orderByDesc('is_pinned')->latest()->take(4)->get(),
            'resources' => Resource::for($cadre)->latest()->take(6)->get(),
            'threads' => ForumThread::visible()->with(['cadre', 'board'])->latest('last_activity_at')->take(6)->get(),
            'cadres' => \App\Models\Cadre::where('status', 'verified')->where('id', '!=', $cadre->id)
                ->latest('verified_at')->take(8)->get(['id', 'name', 'socials', 'level']),
            'cadreCount' => \App\Models\Cadre::where('status', 'verified')->count(),
            'facts' => KbArticle::published()->latest('updated_at')->take(4)->get(),
            'mine' => [
                'threads' => $cadre->threads()->count(),
                'replies' => $cadre->replies()->count(),
                'downloads' => $cadre->downloads()->count(),
                'suggestions' => $cadre->suggestions()->count(),
            ],
        ]);
    }
}
