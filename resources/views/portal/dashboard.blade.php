@extends('layouts.portal')
@section('title', __('My dashboard'))
@section('heading', __('Vanakkam, :name', ['name' => \Illuminate\Support\Str::before($cadre->name, ' ')]))
@section('sub', __('Your work at a glance. Pick a day to see its videos.'))

@section('portal')
@php
    $periodLabel = $period === 'date' ? $from->translatedFormat('j M Y') : __(\App\Http\Controllers\Portal\DashboardController::PERIODS[$period]);
    $keep = fn (array $extra = []) => array_filter($extra + request()->only(['period', 'date']));
@endphp

{{-- Period filter --}}
<form class="dfilter" method="get" action="{{ route('portal.dashboard') }}">
    <nav class="chips" aria-label="{{ __('Period') }}">
        @foreach(\App\Http\Controllers\Portal\DashboardController::PERIODS as $k => $label)
            <a href="{{ route('portal.dashboard', $k === 'today' ? [] : ['period' => $k]) }}" class="chip {{ $period === $k ? 'on' : '' }}">@icon($k === 'today' ? 'clock' : 'calendar') {{ __($label) }}</a>
        @endforeach
    </nav>
    <label class="pickday {{ $period === 'date' ? 'on' : '' }}">@icon('calendar')
        <span class="sr-only">{{ __('Pick a date') }}</span>
        <input type="date" name="date" value="{{ $period === 'date' ? $from->toDateString() : '' }}" max="{{ now()->addMonth()->toDateString() }}" onchange="this.form.submit()">
    </label>
</form>

{{-- My numbers for the period: tap to filter the videos below --}}
<div class="pstats">
    <a href="{{ route('portal.dashboard', $keep()) }}#videos" class="{{ !$status ? 'on' : '' }}"><span class="ic" style="--c:#0f8b8d">@icon('play')</span><b>{{ $stats['videos'] }}</b><small>{{ __('Videos') }} · {{ $periodLabel }}</small></a>
    <a href="{{ route('portal.dashboard', $keep(['status' => 'done'])) }}#videos" class="{{ $status === 'done' ? 'on' : '' }}"><span class="ic" style="--c:#18a04f">@icon('check')</span><b>{{ $stats['done'] }}</b><small>{{ __('I finished') }}</small></a>
    <a href="{{ route('portal.dashboard', $keep(['status' => 'todo'])) }}#videos" class="{{ $status === 'todo' ? 'on' : '' }}"><span class="ic" style="--c:#e08e00">@icon('clock')</span><b>{{ $stats['todo'] }}</b><small>{{ __('Still to do') }}</small></a>
    <a href="{{ route('portal.feed', ['show' => 'mine']) }}"><span class="ic" style="--c:#e3241b">@icon('film')</span><b>{{ $stats['reels'] }}</b><small>{{ __('Reels I posted') }}</small></a>
</div>

{{-- The IT Wing's videos for the period --}}
<section id="videos" class="todaytask">
    <div class="head-row"><h2 class="h-sec">@icon('play') {{ __('Videos') }} <small class="muted">{{ $periodLabel }}@if($status) · {{ $status === 'done' ? __('I finished') : __('Still to do') }}@endif</small></h2>
        <a class="more" href="{{ route('portal.library.calendar') }}">{{ __('Calendar') }} @icon('arrow')</a></div>
    @if($videos->count())
        <p class="muted tt-how">{{ __('For each video: 1. Watch  2. Share  3. Make your reel and add the link.') }}</p>
        <div class="rgrid four">@foreach($videos as $r) @include('portal.partials.rcard', ['progress' => $progress]) @endforeach</div>
        {{ $videos->links() }}
    @else
        <div class="empty slim">@icon('calendar'){{ $status === 'todo' ? __('Nothing left to do here. Well done!') : ($period === 'today' ? __('No new video today yet. Check earlier days or the Feed.') : __('No videos in this period.')) }}</div>
    @endif
</section>

{{-- Every page of the portal as a tile --}}
<h2 class="h-sec">@icon('grid') {{ __('Go to') }}</h2>
<div class="tiles">
    <a href="{{ route('portal.updates') }}" style="--c:#e3241b"><span class="ic">@icon('mic')</span><b>{{ __('Party news') }}</b><small>{{ $tiles['news'] ? trans_choice(':count new today|:count new today', $tiles['news'], ['count' => $tiles['news']]) : __('Official posts') }}</small></a>
    <a href="{{ route('portal.library.calendar') }}" style="--c:#0f8b8d"><span class="ic">@icon('calendar')</span><b>{{ __('Videos & files') }}</b><small>{{ trans_choice(':count today|:count today', $tiles['files'], ['count' => $tiles['files']]) }}</small></a>
    <a href="{{ route('portal.feed') }}" style="--c:#c2185b"><span class="ic">@icon('film')</span><b>{{ __('Feed') }}</b><small>{{ trans_choice(':count reel today|:count reels today', $tiles['feed'], ['count' => $tiles['feed']]) }}</small></a>
    <a href="{{ route('portal.forum') }}" style="--c:#3f51b5"><span class="ic">@icon('chat')</span><b>{{ __('Discuss') }}</b><small>{{ trans_choice(':count active today|:count active today', $tiles['discuss'], ['count' => $tiles['discuss']]) }}</small></a>
    <a href="{{ route('portal.cadres') }}" style="--c:#6d4c41"><span class="ic">@icon('people')</span><b>{{ __('Most active cadres') }}</b><small>@if($tiles['top']){{ __('Top') }}: {{ \Illuminate\Support\Str::limit($tiles['top']->name, 18) }} · @endif{{ $tiles['cadres'] }} {{ __('Cadres') }}</small></a>
    <a href="{{ route('portal.suggestions') }}" style="--c:#e08e00"><span class="ic">@icon('bulb')</span><b>{{ __('Suggestions') }}</b><small>{{ __('Mine') }}: {{ $tiles['suggestions'] }}</small></a>
    <a href="{{ route('knowledge.index') }}" style="--c:#2e7d32"><span class="ic">@icon('shield')</span><b>{{ __('Facts & policy') }}</b><small>{{ trans_choice(':count article|:count articles', $tiles['facts'], ['count' => $tiles['facts']]) }}</small></a>
    <a href="{{ route('portal.profile') }}" style="--c:#455a64"><span class="ic">@icon('user')</span><b>{{ __('Profile') }}</b><small>{{ $cadre->level_label }} · {{ __('My replies') }}: {{ $tiles['replies'] }}</small></a>
</div>
@endsection
