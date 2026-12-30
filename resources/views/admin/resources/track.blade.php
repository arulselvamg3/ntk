@extends('layouts.admin')
@section('title', 'Track: '.\Illuminate\Support\Str::limit($item->title, 60))
@section('actions')
    <a class="btn btn-light" href="{{ route('admin.resources.index') }}">← All resources</a>
    @if($item->external_url)<a class="btn btn-light" href="{{ $item->external_url }}" target="_blank" rel="noopener">Open the video ↗</a>@endif
@endsection
@section('content')
@php($pct = fn ($n) => $summary['total'] ? round($n / $summary['total'] * 100) : 0)
<div class="track-sum">
    <div><b>{{ $summary['total'] }}</b><span>verified cadres{{ $district ? ' in '.$district : '' }}</span></div>
    <div><b>{{ $summary['opened'] }}</b><span>opened it</span><i style="--w: {{ $pct($summary['opened']) }}%"></i></div>
    <div><b>{{ $summary['shared'] }}</b><span>shared it</span><i style="--w: {{ $pct($summary['shared']) }}%"></i></div>
    <div class="main"><b>{{ $summary['posted'] }}</b><span>posted their reel</span><i style="--w: {{ $pct($summary['posted']) }}%"></i></div>
</div>

<div class="tabs">
    <a href="{{ route('admin.resources.track', [$item] + request()->except('show')) }}" class="{{ !$show ? 'on' : '' }}">Everyone</a>
    <a href="{{ route('admin.resources.track', [$item, 'show' => 'todo'] + request()->except('show')) }}" class="{{ $show === 'todo' ? 'on' : '' }}">Not posted yet <em>{{ $summary['total'] - $summary['posted'] }}</em></a>
    <a href="{{ route('admin.resources.track', [$item, 'show' => 'done'] + request()->except('show')) }}" class="{{ $show === 'done' ? 'on' : '' }}">Posted <em>{{ $summary['posted'] }}</em></a>
</div>
<div class="box">
    <form class="filters" style="margin-bottom:14px">
        @if($show)<input type="hidden" name="show" value="{{ $show }}">@endif
        <select name="district" onchange="this.form.submit()"><option value="">All districts</option>
            @foreach($districts as $d)<option @selected($district === $d)>{{ $d }}</option>@endforeach</select>
    </form>
    <table>
        <tr><th>Cadre</th><th>Opened</th><th>Shared on</th><th>Their reels / posts</th></tr>
        @forelse($rows as $r)
            <tr>
                <td><b>{{ $r->cadre->name }}</b><br><small class="muted">{{ $r->cadre->district }} · <a href="tel:{{ $r->cadre->phone }}">{{ $r->cadre->phone }}</a></small></td>
                <td>@if($r->opened)<span class="state done">✓ {{ $r->opened->format('d M, H:i') }}</span>@else<span class="muted">Not yet</span>@endif</td>
                <td>@forelse($r->shared as $p)<span class="pill on">{{ \App\Models\ResourceAction::PLATFORMS[$p][0] ?? $p }}</span> @empty<span class="muted">Not yet</span>@endforelse</td>
                <td>@forelse($r->posts as $t)<a href="{{ $t->link_url }}" target="_blank" rel="noopener nofollow">{{ $t->platform[0] ?? 'Link' }} ↗</a> <small class="muted">{{ $t->created_at->format('d M') }}</small><br>@empty<span class="state pending">Not posted</span>@endforelse</td>
            </tr>
        @empty <tr><td colspan="4" class="empty">No cadres here.</td></tr>
        @endforelse
    </table>
</div>
@endsection
