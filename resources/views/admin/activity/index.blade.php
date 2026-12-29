@extends('layouts.admin')
@section('title', 'Activity Log')
@section('content')
@php($super = auth()->user()->isSuperAdmin())
@php($filtered = request()->filled("user_id") || request()->filled("action") || request()->filled("module"))
<div class="box">
    <form class="filters" style="margin-bottom:14px">
        <select name="user_id"><option value="">Everyone</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>@endforeach</select>
        <select name="action"><option value="">All actions</option>@foreach($actions as $a)<option @selected(request('action') === $a)>{{ $a }}</option>@endforeach</select>
        <select name="module"><option value="">All sections</option>@foreach(\App\Support\Access::MODULES as $k => [$label])<option value="{{ $k }}" @selected(request('module') === $k)>{{ $label }}</option>@endforeach</select>
        <button class="btn btn-light">Filter</button>
        @if(request()->hasAny(['user_id', 'action', 'module']))<a href="{{ route('admin.activity') }}">Clear</a>@endif
    </form>
    @if($super && $items->total())
        <form method="post" action="{{ route('admin.activity.clear', request()->only(['user_id', 'action', 'module'])) }}" class="clearlog" data-confirm="Delete these log entries permanently? This cannot be undone.">
            @csrf @method('DELETE')
            <b>Clear log</b>
            <select name="scope" aria-label="What to delete">
                <option value="filtered">{{ $filtered ? 'Everything matching this filter' : 'Everything' }} ({{ $items->total() }})</option>
                <option value="30">Older than 30 days</option>
                <option value="90">Older than 90 days</option>
                <option value="365">Older than 1 year</option>
            </select>
            <button class="btn btn-danger btn-sm">Delete permanently</button>
            <small>Only super admins can do this. A single line recording the clear is kept.</small>
        </form>
    @endif
    <table>
        <tr><th>When</th><th>Who</th><th>Action</th><th>Section</th><th>Item</th><th>IP</th>@if($super)<th></th>@endif</tr>
        @forelse($items as $log)
            <tr>
                <td title="{{ $log->created_at }}">{{ $log->created_at?->diffForHumans() }}</td>
                <td>{{ $log->user?->name ?? $log->user_name ?? '—' }}</td>
                <td><span class="act act-{{ \Illuminate\Support\Str::slug($log->action) }}">{{ $log->action }}</span></td>
                <td>{{ $log->module ? \App\Support\Access::moduleLabel($log->module) : '—' }}</td>
                <td>{{ $log->subject ?? '—' }}</td>
                <td><small>{{ $log->ip }}</small></td>
                @if($super)
                    <td class="actions">
                        <form method="post" action="{{ route('admin.activity.purge', $log) }}" data-confirm="Delete this entry permanently?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" title="Delete entry">Delete</button></form>
                    </td>
                @endif
            </tr>
        @empty <tr><td colspan="{{ $super ? 7 : 6 }}" class="empty">Nothing recorded yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
