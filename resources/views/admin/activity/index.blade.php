@extends('layouts.admin')
@section('title', 'Activity Log')
@section('content')
<div class="box">
    <form class="filters" style="margin-bottom:14px">
        <select name="user_id"><option value="">Everyone</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>@endforeach</select>
        <select name="action"><option value="">All actions</option>@foreach($actions as $a)<option @selected(request('action') === $a)>{{ $a }}</option>@endforeach</select>
        <select name="module"><option value="">All sections</option>@foreach(\App\Support\Access::MODULES as $k => [$label])<option value="{{ $k }}" @selected(request('module') === $k)>{{ $label }}</option>@endforeach</select>
        <button class="btn btn-light">Filter</button>
        @if(request()->hasAny(['user_id', 'action', 'module']))<a href="{{ route('admin.activity') }}">Clear</a>@endif
    </form>
    <table>
        <tr><th>When</th><th>Who</th><th>Action</th><th>Section</th><th>Item</th><th>IP</th></tr>
        @forelse($items as $log)
            <tr>
                <td title="{{ $log->created_at }}">{{ $log->created_at?->diffForHumans() }}</td>
                <td>{{ $log->user?->name ?? $log->user_name ?? '—' }}</td>
                <td><span class="act act-{{ \Illuminate\Support\Str::slug($log->action) }}">{{ $log->action }}</span></td>
                <td>{{ $log->module ? \App\Support\Access::moduleLabel($log->module) : '—' }}</td>
                <td>{{ $log->subject ?? '—' }}</td>
                <td><small>{{ $log->ip }}</small></td>
            </tr>
        @empty <tr><td colspan="6" class="empty">Nothing recorded yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
