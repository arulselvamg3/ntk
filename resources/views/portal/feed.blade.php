@extends('layouts.portal')
@section('title', __('Feed'))
@section('heading', __('Feed'))
@section('sub', __('Reels and posts made by cadres. Watch them, share them, cheer each other on.'))

@section('portal')
<div class="feedbar">
    <nav class="chips" aria-label="{{ __('Show') }}">
        <a href="{{ route('portal.feed', request()->except(['show', 'page'])) }}" class="chip {{ !$show ? 'on' : '' }}">@icon('film') {{ __('All') }}</a>
        <a href="{{ route('portal.feed', ['show' => 'today'] + request()->except(['show', 'page'])) }}" class="chip {{ $show === 'today' ? 'on' : '' }}">@icon('clock') {{ __('Today') }} <em>{{ $todayCount }}</em></a>
        <a href="{{ route('portal.feed', ['show' => 'mine'] + request()->except(['show', 'page'])) }}" class="chip {{ $show === 'mine' ? 'on' : '' }}">@icon('user') {{ __('Mine') }}</a>
    </nav>
    <a class="btn btn-sm" href="{{ route('portal.library.calendar') }}">@icon('plus') {{ __('Add my reel') }}</a>
</div>
@include('portal.partials.filters', ['fields' => ['who', 'channel', 'district', 'from'], 'placeholder' => __('Search reels and posts'), 'keep' => ['show', 'video']])
@php($total = $groups->sum('total'))
@if($total)<p class="muted small">{{ trans_choice(':count result|:count results', $total, ['count' => $total]) }}</p>@endif
<p class="muted feedsum">@icon('people') {{ trans_choice(':count cadre posted today|:count cadres posted today', $todayCadres, ['count' => $todayCadres]) }}</p>

@if($video)
    <div class="alert">@icon('folder') {{ __('Made from') }}: <b>{{ $video->tr('title') }}</b>
        <a class="link" href="{{ route('portal.feed', request()->except(['video', 'page'])) }}">{{ __('Show all') }}</a></div>
@endif

@forelse($groups as $g)
    <section class="fgroup">
        <header class="fg-head">
            @if($g['video'])
                <a class="fg-thumb" href="{{ route('portal.library.show', $g['video']) }}">
                    @if($g['video']->thumb_url)<img src="{{ $g['video']->thumb_url }}" alt="" loading="lazy">@else @icon($g['video']->kind_icon) @endif
                </a>
                <div class="fg-text">
                    <small>{{ __('Source video') }} · {{ $g['video']->day->translatedFormat('j M Y') }}</small>
                    <a href="{{ route('portal.library.show', $g['video']) }}"><b>{{ $g['video']->tr('title') }}</b></a>
                </div>
            @else
                <span class="fg-thumb plain">@icon('film')</span>
                <div class="fg-text"><small>{{ __('Not made from a party video') }}</small><b>{{ __('Other posts') }}</b></div>
            @endif
            <span class="fg-count">@icon('film') {{ trans_choice(':count reel|:count reels', $g['total'], ['count' => $g['total']]) }}</span>
            @if(! $video && $g['video'] && $g['total'] > $g['reels']->count())
                <a class="fg-all" href="{{ route('portal.feed', ['video' => $g['video']->slug] + request()->except(['video', 'page'])) }}">{{ __('See all') }} @icon('arrow')</a>
            @endif
        </header>
        <div class="reels-grid">@foreach($g['reels'] as $t) @include('portal.partials.reel') @endforeach</div>
    </section>
@empty
    <div class="empty">@icon('film'){{ $show === 'mine' ? __('You have not added a reel yet. Open today\'s video and follow the 3 steps.') : __('No reels here yet.') }}</div>
@endforelse
{{ $pager->links() }}
@endsection
