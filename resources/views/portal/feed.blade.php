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
@if($items->total())<p class="muted small">{{ trans_choice(':count result|:count results', $items->total(), ['count' => $items->total()]) }}</p>@endif
<p class="muted feedsum">@icon('people') {{ trans_choice(':count cadre posted today|:count cadres posted today', $todayCadres, ['count' => $todayCadres]) }}</p>

@if($video)
    <div class="alert">@icon('folder') {{ __('Made from') }}: <b>{{ $video->tr('title') }}</b>
        <a class="link" href="{{ route('portal.feed', request()->except(['video', 'page'])) }}">{{ __('Show all') }}</a></div>
@endif

@if($items->count())
    <div class="reels-grid">@foreach($items as $t) @include('portal.partials.reel') @endforeach</div>
    {{ $items->links() }}
@else
    <div class="empty">@icon('film'){{ $show === 'mine' ? __('You have not added a reel yet. Open today\'s video and follow the 3 steps.') : __('No reels here yet.') }}</div>
@endif
@endsection
