@extends('layouts.admin')
@section('title', 'Portal reports')
@section('actions')
    <form class="filters"><select name="days" onchange="this.form.submit()">
        @foreach([7 => 'Last 7 days', 30 => 'Last 30 days', 90 => 'Last 90 days', 365 => 'Last 12 months'] as $d => $l)<option value="{{ $d }}" @selected($days === $d)>{{ $l }}</option>@endforeach
    </select></form>
    @allowed('cadres.view')<a class="btn btn-light" href="{{ route('admin.cadres.export') }}">⇩ Cadres CSV</a>@endallowed
@endsection
@section('content')
<div class="stats">
    @foreach($totals as $label => $n)<div class="stat"><b>{{ number_format($n) }}</b>{{ $label }}</div>@endforeach
</div>

@php
    // Daily activity as simple bars (no chart library needed).
    $dates = collect(range($days - 1, 0))->map(fn ($i) => now()->subDays($i)->toDateString());
    $max = max(1, collect($series)->flatten()->max() ?? 1);
    $colors = ['Registrations' => '#e3241b', 'Forum posts' => '#0f8b8d', 'Replies' => '#3f51b5', 'Downloads' => '#e08e00'];
@endphp
<div class="box">
    <h2>Activity per day</h2>
    <div class="legend">@foreach($colors as $l => $c)<span><i style="background:{{ $c }}"></i>{{ $l }} ({{ $series[$l]->sum() }})</span>@endforeach</div>
    <div class="spark" style="--n: {{ $dates->count() }}">
        @foreach($dates as $d)
            <div class="day" title="{{ \Carbon\Carbon::parse($d)->format('d M') }}: @foreach($colors as $l => $c){{ $l }} {{ $series[$l][$d] ?? 0 }}{{ $loop->last ? '' : ', ' }}@endforeach">
                @foreach($colors as $l => $c)<i style="height: {{ round((($series[$l][$d] ?? 0) / $max) * 100) }}%; background: {{ $c }}"></i>@endforeach
            </div>
        @endforeach
    </div>
    <div class="spark-axis"><span>{{ $since->format('d M') }}</span><span>Today</span></div>
</div>

<div class="form-grid" style="grid-template-columns:1fr 1fr">
    <div class="box">
        <h2>Verified cadres by district</h2>
        @php($dmax = max(1, $districts->max('c') ?? 1))
        <table class="bars">
            @forelse($districts as $d)
                <tr><td>{{ $d->district }}</td><td style="width:55%"><span class="bar" style="width: {{ round($d->c / $dmax * 100) }}%"></span></td><td><b>{{ $d->c }}</b></td></tr>
            @empty <tr><td class="empty">No verified cadres yet.</td></tr>
            @endforelse
        </table>
    </div>
    <div>
        <div class="box">
            <h2>Cadres by status &amp; role</h2>
            <table>
                @foreach(\App\Support\Portal::STATUSES as $k => $v)<tr><td><span class="state {{ $k }}">{{ $v }}</span></td><td><b>{{ $byStatus[$k] ?? 0 }}</b></td></tr>@endforeach
                @foreach(\App\Support\Portal::LEVELS as $k => $v)<tr><td>{{ $v }}s (verified)</td><td><b>{{ $byLevel[$k] ?? 0 }}</b></td></tr>@endforeach
            </table>
        </div>
        <div class="box">
            <h2>Shared content by platform</h2>
            <table>
                @forelse($sharedLinks as $p => $n)<tr><td>{{ $p }}</td><td><b>{{ $n }}</b></td></tr>
                @empty <tr><td class="empty">No links shared in this period.</td></tr>
                @endforelse
            </table>
        </div>
    </div>
</div>

<div class="form-grid" style="grid-template-columns:1fr 1fr">
    <div class="box">
        <h2>Most downloaded resources</h2>
        <table>
            <tr><th>Resource</th><th>In period</th><th>All time</th></tr>
            @forelse($topResources as $r)<tr><td>{{ $r->title }}</td><td><b>{{ $r->downloads_count }}</b></td><td>{{ $r->download_count }}</td></tr>
            @empty <tr><td colspan="3" class="empty">No resources yet.</td></tr>
            @endforelse
        </table>
    </div>
    <div class="box">
        <h2>Most active cadres</h2>
        <table>
            <tr><th>Cadre</th><th>Posts</th><th>Replies</th></tr>
            @forelse($topContributors as $c)<tr><td>{{ $c->name }}<br><small>{{ $c->district }}</small></td><td>{{ $c->threads_count }}</td><td>{{ $c->replies_count }}</td></tr>
            @empty <tr><td colspan="3" class="empty">No forum activity in this period.</td></tr>
            @endforelse
        </table>
        <h2 style="margin-top:18px">Suggestions by topic</h2>
        <table>
            @forelse($suggestionsByTopic as $t => $n)<tr><td>{{ \App\Support\Portal::SUGGESTION_TOPICS[$t] ?? $t }}</td><td><b>{{ $n }}</b></td></tr>
            @empty <tr><td class="empty">No suggestions in this period.</td></tr>
            @endforelse
        </table>
    </div>
</div>
@endsection
