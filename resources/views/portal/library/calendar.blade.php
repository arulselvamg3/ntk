@extends('layouts.portal')
@section('title', __('Videos & files'))
@section('heading', __('Videos & files'))
@section('sub', __('Every day the IT Wing adds videos. Open, share, make your reel, add the link.'))

@section('portal')
@php
    $prev = $month->copy()->subMonth(); $next = $month->copy()->addMonth();
    $q = fn ($m, $d = null) => array_filter(['month' => $m->format('Y-m'), 'day' => $d, 'kind' => $kind]);
    $start = $month->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
    $end = $month->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SUNDAY);
@endphp
<div class="libbar">
    @include('portal.library.views')
    <nav class="seg" aria-label="{{ __('Type') }}">
        <a href="{{ route('portal.library.calendar', ['month' => $month->format('Y-m')]) }}" class="{{ !$kind ? 'on' : '' }}">@icon('folder') {{ __('All types') }}</a>
        <a href="{{ route('portal.library.calendar', ['month' => $month->format('Y-m'), 'kind' => 'video']) }}" class="{{ $kind ? 'on' : '' }}">@icon('play') {{ __('Videos') }}</a>
    </nav>
</div>

<div class="calgrid">
<div class="calwrap">
    <div class="calhead">
        <a class="calnav" href="{{ route('portal.library.calendar', $q($prev)) }}" aria-label="{{ __('Previous month') }}">@icon('back')</a>
        <h2>{{ $month->translatedFormat('F Y') }} <small>{{ trans_choice(':count clip|:count clips', $byDay->flatten()->count(), ['count' => $byDay->flatten()->count()]) }}</small></h2>
        <a class="calnav" href="{{ route('portal.library.calendar', $q($next)) }}" aria-label="{{ __('Next month') }}">@icon('arrow')</a>
        @unless($month->isSameMonth(now()))<a class="btn btn-sm btn-line" href="{{ route('portal.library.calendar', $q(now())) }}">{{ __('Today') }}</a>@endunless
    </div>

    <div class="cal" role="grid">
        @for($i = 0; $i < 7; $i++)<div class="wd" role="columnheader">{{ $start->copy()->addDays($i)->translatedFormat('D') }}</div>@endfor
        @for($d = $start->copy(); $d <= $end; $d->addDay())
            @php($clips = $byDay->get($d->toDateString(), collect()))
            @if(!$d->isSameMonth($month))
                <div class="cell out" aria-hidden="true"><span class="dn">{{ $d->day }}</span></div>
            @elseif($clips->isEmpty())
                <a class="cell {{ $d->isToday() ? 'today' : '' }} {{ $day && $d->isSameDay($day) ? 'on' : '' }}" href="{{ route('portal.library.calendar', $q($month, $d->toDateString())) }}#day"><span class="dn">{{ $d->day }}</span></a>
            @else
                <a class="cell has {{ $d->isToday() ? 'today' : '' }} {{ $day && $d->isSameDay($day) ? 'on' : '' }}" href="{{ route('portal.library.calendar', $q($month, $d->toDateString())) }}#day"
                   aria-label="{{ $d->translatedFormat('j F') }}: {{ trans_choice(':count clip|:count clips', $clips->count(), ['count' => $clips->count()]) }}">
                    <span class="dn">{{ $d->day }}</span>
                    <span class="thumbs">@foreach($clips->take(2) as $c)@if($c->thumb_url)<img src="{{ $c->thumb_url }}" alt="" loading="lazy">@else<span class="noimg">@icon($c->kind_icon)</span>@endif @endforeach</span>
                    <em>{{ $clips->count() }}</em>
                </a>
            @endif
        @endfor
    </div>
</div>

<section id="day" class="dayclips">
    @if($day)
        <h2 class="h-sec">@icon('calendar') {{ $day->isToday() ? __('Today') . ', ' . $day->translatedFormat('j F') : $day->translatedFormat('j F Y, l') }} <small class="muted">({{ $dayClips->count() }})</small></h2>
        @if($dayClips->count())
            <div class="rgrid">@foreach($dayClips as $r) @include('portal.partials.rcard') @endforeach</div>
        @else
            <div class="empty">@icon('calendar'){{ $day->isToday() ? __('No new video today yet. Check earlier days or the Feed.') : __('No clips on this day.') }}</div>
        @endif
    @else
        <div class="empty">@icon('calendar'){{ __('No clips in this month yet.') }}</div>
    @endif
</section>
</div>

@if($months->count())
    <div class="monthjump">
        <b>{{ __('Months with clips') }}</b>
        @foreach($months as $m => $n)
            @php($mm = \Carbon\Carbon::createFromFormat('!Y-m', $m))
            <a href="{{ route('portal.library.calendar', $q($mm)) }}" class="chip {{ $mm->isSameMonth($month) ? 'on' : '' }}">{{ $mm->translatedFormat('M Y') }} <em>{{ $n }}</em></a>
        @endforeach
    </div>
@endif
@endsection
