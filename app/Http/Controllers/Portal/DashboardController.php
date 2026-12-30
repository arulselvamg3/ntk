<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Cadre;
use App\Models\ForumReply;
use App\Models\ForumThread;
use App\Models\KbArticle;
use App\Models\Resource;
use App\Models\ResourceAction;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * My dashboard: pick a period (today by default), see the IT Wing's videos for it with my progress,
 * my numbers for that period, and one tile per page of the portal.
 */
class DashboardController extends Controller
{
    public const PERIODS = ['today' => 'Today', 'yesterday' => 'Yesterday', 'week' => 'This week', 'month' => 'This month'];

    public function __invoke(Request $request)
    {
        $cadre = auth('cadre')->user();
        [$period, $from, $to] = $this->period($request);
        $status = in_array($request->status, ['todo', 'done'], true) ? $request->status : null;

        $base = Resource::for($cadre)->whereBetween('clip_date', [$from->toDateString(), $to->toDateString()]);
        $mineDone = fn ($q) => $q->where('cadre_id', $cadre->id)->where('action', 'post');
        $total = (clone $base)->count();
        $doneCount = (clone $base)->whereHas('actions', $mineDone)->count();

        $shown = (clone $base)->with('category')->withStats()
            ->when($status === 'done', fn ($q) => $q->whereHas('actions', $mineDone))
            ->when($status === 'todo', fn ($q) => $q->whereDoesntHave('actions', $mineDone))
            ->orderByDesc('clip_date')->latest()->paginate(12)->withQueryString()->fragment('videos');
        $progress = ResourceAction::progressFor($cadre, $shown->pluck('id'));

        $todayStart = now()->startOfDay();
        $top = Cadre::where('status', 'verified')->withPostCount()->first();

        return view('portal.dashboard', [
            'period' => $period, 'from' => $from, 'to' => $to, 'status' => $status,
            'videos' => $shown, 'progress' => $progress,
            'stats' => [
                'videos' => $total,
                'done' => $doneCount,
                'todo' => $total - $doneCount,
                'reels' => $cadre->threads()->whereNotNull('link_url')->whereBetween('created_at', [$from, $to])->count(),
            ],
            'tiles' => [
                'news' => ForumThread::official()->visible()->where('created_at', '>=', $todayStart)->count(),
                'files' => Resource::for($cadre)->whereDate('clip_date', today())->count(),
                'feed' => ForumThread::community()->visible()->whereNotNull('link_url')->where('created_at', '>=', $todayStart)->count(),
                'discuss' => ForumThread::community()->visible()->where('last_activity_at', '>=', $todayStart)->count(),
                'cadres' => Cadre::where('status', 'verified')->count(),
                'top' => $top,
                'suggestions' => $cadre->suggestions()->count(),
                'facts' => KbArticle::published()->count(),
                'replies' => ForumReply::where('cadre_id', $cadre->id)->count(),
            ],
        ]);
    }

    /** @return array{0: string, 1: Carbon, 2: Carbon} */
    private function period(Request $request): array
    {
        $day = rescue(fn () => Carbon::createFromFormat('!Y-m-d', (string) $request->date), null, false);
        if ($day) {
            return ['date', $day->copy()->startOfDay(), $day->copy()->endOfDay()];
        }

        return match ($request->period) {
            'yesterday' => ['yesterday', now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
            'week' => ['week', now()->startOfWeek(Carbon::MONDAY), now()->endOfWeek(Carbon::SUNDAY)],
            'month' => ['month', now()->startOfMonth(), now()->endOfMonth()],
            default => ['today', now()->startOfDay(), now()->endOfDay()],
        };
    }
}
