@extends('layouts.admin')
@section('title', 'Cadres')
@section('actions')
    <a class="btn btn-light" href="{{ route('admin.cadres.export', request()->query()) }}">⇩ Export CSV</a>
    @allowed('cadres.create')<a class="btn btn-red" href="{{ route('admin.cadres.create') }}">+ Add cadre</a>@endallowed
@endsection
@section('content')
@php($statuses = \App\Support\Portal::STATUSES)
<div class="tabs">
    <a href="{{ route('admin.cadres.index', request()->except(['status', 'page'])) }}" class="{{ !request('status') ? 'on' : '' }}">All <em>{{ $counts->sum() }}</em></a>
    @foreach($statuses as $k => $v)
        <a href="{{ route('admin.cadres.index', ['status' => $k] + request()->except(['status', 'page'])) }}" class="{{ request('status') === $k ? 'on' : '' }} {{ $k }}">{{ $v }} <em>{{ $counts[$k] ?? 0 }}</em></a>
    @endforeach
</div>
<div class="box">
    <form class="filters" style="margin-bottom:14px">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <select name="district" onchange="this.form.submit()"><option value="">All districts</option>
            @foreach(\App\Support\Portal::districts() as $d)<option @selected(request('district') === $d)>{{ $d }}</option>@endforeach</select>
        <select name="level" onchange="this.form.submit()"><option value="">All portal roles</option>
            @foreach(\App\Support\Portal::LEVELS as $k => $v)<option value="{{ $k }}" @selected(request('level') === $k)>{{ $v }}</option>@endforeach</select>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Name, phone or email"><button class="btn btn-light">Search</button>
    </form>
    <table>
        <tr><th>Cadre</th><th>Phone</th><th>District</th><th>Portal role</th><th>Status</th><th></th></tr>
        @forelse($items as $c)
            <tr>
                <td><b>{{ $c->name }}</b>@if($c->about)<br><small class="muted">{{ \Illuminate\Support\Str::limit($c->about, 70) }}</small>@endif
                    @if($c->socialLinks())<br><small>@foreach($c->socialLinks() as $k => $u)<a href="{{ $u }}" target="_blank" rel="noopener nofollow">{{ ucfirst($k) }}</a> @endforeach</small>@endif</td>
                <td>@if($c->phone)<a href="tel:{{ $c->phone }}">{{ $c->phone }}</a><br>@endif<small>{{ $c->email }}</small></td>
                <td>@if($c->country)<span class="pill gold">{{ $c->country }}</span>@if($c->district)<br><small>from {{ $c->district }}</small>@endif @else{{ $c->district }}@endif @if($c->constituency)<br><small>{{ $c->constituency }}</small>@endif</td>
                <td><span class="role-tag {{ $c->level === 'member' ? 'none' : '' }}">{{ $c->level_label }}</span></td>
                <td><span class="state {{ $c->status }}">{{ $c->status_label }}</span><br><small class="muted">Registered {{ $c->created_at->format('d M Y') }}</small></td>
                <td class="actions">
                    @allowed('cadres.edit')
                        @if($c->status !== 'verified')
                            <form method="post" action="{{ route('admin.cadres.status', $c) }}">@csrf @method('PUT')<input type="hidden" name="status" value="verified"><button class="btn btn-sm btn-green">✓ Verify</button></form>
                        @endif
                        @if($c->status === 'pending')
                            <form method="post" action="{{ route('admin.cadres.status', $c) }}" data-prompt="Reason (shown to the cadre, optional):">@csrf @method('PUT')<input type="hidden" name="status" value="rejected"><input type="hidden" name="status_note"><button class="btn btn-sm btn-danger">Reject</button></form>
                        @endif
                        <a class="btn btn-light btn-sm" href="{{ route('admin.cadres.edit', $c) }}">Edit</a>
                    @endallowed
                    @allowed('cadres.delete')@include('admin.partials.delete', ['action' => route('admin.cadres.destroy', $c), 'confirm' => 'Remove this cadre and their portal access?'])@endallowed
                </td>
            </tr>
        @empty <tr><td colspan="6" class="empty">No cadres here. Cadres register at {{ route('portal.register') }}</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@push('scripts')
<script>
document.querySelectorAll('form[data-prompt]').forEach(f => f.addEventListener('submit', e => {
    const v = prompt(f.dataset.prompt, '');
    if (v === null) { e.preventDefault(); return; }
    f.querySelector('[name=status_note]').value = v;
}));
</script>
@endpush
@endsection
