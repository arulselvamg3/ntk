<?php

namespace App\Http\Controllers\Admin;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityController extends AdminController
{
    public function index(Request $request)
    {
        $items = ActivityLog::query()
            ->when($request->user_id, fn ($q, $id) => $q->where('user_id', $id))
            ->when($request->action, fn ($q, $a) => $q->where('action', $a))
            ->when($request->module, fn ($q, $m) => $q->where('module', $m))
            ->latest('created_at')->latest('id')
            ->paginate(40)->withQueryString();

        return view('admin.activity.index', [
            'items' => $items,
            'users' => User::orderBy('name')->get(['id', 'name']),
            'actions' => ActivityLog::distinct()->orderBy('action')->pluck('action'),
        ]);
    }
}
