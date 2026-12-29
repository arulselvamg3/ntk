<?php

namespace App\Http\Controllers\Admin;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityController extends AdminController
{
    public function index(Request $request)
    {
        $items = $this->filtered($request)
            ->latest('created_at')->latest('id')
            ->paginate(40)->withQueryString();

        return view('admin.activity.index', [
            'items' => $items,
            'users' => User::orderBy('name')->get(['id', 'name']),
            'actions' => ActivityLog::distinct()->orderBy('action')->pluck('action'),
        ]);
    }

    /** Delete one entry for good. Super admin only. */
    public function purge(ActivityLog $log)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);
        $log->delete();

        return back()->with('success', 'Entry deleted.');
    }

    /**
     * Permanently clear the log: everything matching the current filter, or only entries older than N days.
     * Super admin only. One line is kept saying who cleared it, so the clearing itself is not invisible.
     */
    public function clear(Request $request)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);
        $data = $request->validate(['scope' => 'required|in:filtered,30,90,365']);

        $q = $this->filtered($request);
        if ($data['scope'] !== 'filtered') {
            $q->where('created_at', '<', now()->subDays((int) $data['scope']));
        }
        $count = $q->delete();

        ActivityLog::record('log cleared', 'activity', $count.' '.($count === 1 ? 'entry' : 'entries').' deleted');

        return redirect()->route('admin.activity')->with('success', $count.' '.($count === 1 ? 'entry' : 'entries').' deleted permanently.');
    }

    private function filtered(Request $request)
    {
        return ActivityLog::query()
            ->when($request->user_id, fn ($q, $id) => $q->where('user_id', $id))
            ->when($request->action, fn ($q, $a) => $q->where('action', $a))
            ->when($request->module, fn ($q, $m) => $q->where('module', $m));
    }
}
