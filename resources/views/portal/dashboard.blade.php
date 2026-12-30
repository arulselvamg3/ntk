@extends('layouts.portal')
@section('title', __('Today'))
@section('heading', __('Vanakkam, :name', ['name' => \Illuminate\Support\Str::before($cadre->name, ' ')]))
@section('sub', __('Pick a video or file, make your post, share it here.'))

@section('portal')
<div class="pstats">
    <a href="{{ route('portal.library.calendar') }}"><span class="ic" style="--c:#0f8b8d">@icon('calendar')</span><b>{{ $mine['downloads'] }}</b><small>{{ __('Videos I worked on') }}</small></a>
    <a href="{{ route('portal.feed', ['show' => 'mine']) }}"><span class="ic" style="--c:#e3241b">@icon('film')</span><b>{{ $mine['reels'] }}</b><small>{{ __('Reels I posted') }}</small></a>
    <a href="{{ route('portal.forum') }}"><span class="ic" style="--c:#3f51b5">@icon('chat')</span><b>{{ $mine['replies'] }}</b><small>{{ __('My replies') }}</small></a>
    <a href="{{ route('portal.suggestions') }}"><span class="ic" style="--c:#e08e00">@icon('bulb')</span><b>{{ $mine['suggestions'] }}</b><small>{{ __('My suggestions') }}</small></a>
</div>

<section class="todaytask">
    <div class="head-row"><h2 class="h-sec">@icon('calendar') {{ __("Today's videos") }} <small class="muted">{{ now()->translatedFormat('j M') }}</small></h2>
        <a class="more" href="{{ route('portal.library.calendar') }}">{{ __('Earlier days') }} @icon('arrow')</a></div>
    @if($today->count())
        <p class="muted tt-how">{{ __('For each video: 1. Watch  2. Share  3. Make your reel and add the link.') }}</p>
        <div class="rgrid">@foreach($today as $r) @include('portal.partials.rcard', ['progress' => $todayProgress]) @endforeach</div>
    @else
        <div class="empty slim">@icon('calendar'){{ __('No new video today yet. Check earlier days or the Feed.') }}</div>
    @endif
</section>

@if($updates->count())
    <div class="head-row"><h2 class="h-sec">@icon('mic') {{ __('Party news') }}</h2><a class="more" href="{{ route('portal.updates') }}">{{ __('See all') }} @icon('arrow')</a></div>
    <div class="feed compact">@foreach($updates as $t) @include('portal.partials.fcard') @endforeach</div>
@endif

@if($announcements->count())
    <h2 class="h-sec">@icon('mic') {{ __('From the IT Wing') }}</h2>
    <div class="notices">
        @foreach($announcements as $a)
            <article class="notice {{ $a->is_pinned ? 'pinned' : '' }}">
                <div class="nhead"><b>@if($a->is_pinned)@icon('pinned') @endif{{ $a->tr('title') }}</b><small>{{ $a->created_at->format('d M Y') }}</small></div>
                @if($a->tr('body'))<p>{!! nl2br(e($a->tr('body'))) !!}</p>@endif
                <div class="row-btns">
                    @if($a->resource && $a->resource->visibleTo($cadre))<a class="btn btn-sm" href="{{ route('portal.library.show', $a->resource) }}">@icon('folder') {{ __('Open the resource') }}</a>@endif
                    @if($a->link_url)<a class="btn btn-sm btn-line" href="{{ $a->link_url }}" target="_blank" rel="noopener">@icon('external') {{ __('Open link') }}</a>@endif
                </div>
            </article>
        @endforeach
    </div>
@endif

<div class="head-row"><h2 class="h-sec">@icon('folder') {{ __('New in the library') }}</h2><a class="more" href="{{ route('portal.library') }}">{{ __('See all') }} @icon('arrow')</a></div>
@if($resources->count())
    <div class="rgrid four">@foreach($resources as $r) @include('portal.partials.rcard') @endforeach</div>
@else
    <div class="empty">@icon('folder'){{ __('The IT Wing has not added resources yet.') }}</div>
@endif

<div class="head-row"><h2 class="h-sec">@icon('people') {{ __('Most active cadres') }} <small class="muted">({{ $cadreCount }})</small></h2><a class="more" href="{{ route('portal.cadres') }}">{{ __('See all') }} @icon('arrow')</a></div>
@if($cadres->count())
    <div class="cgrid">@foreach($cadres as $c) @include('portal.partials.cadre-card', ['rank' => $loop->iteration]) @endforeach</div>
@else
    <div class="empty">@icon('people'){{ __('Other verified cadres will appear here.') }}</div>
@endif

<div class="pgrid">
    <div>
        <div class="head-row"><h2 class="h-sec">@icon('chat') {{ __('Latest in the forum') }}</h2><a class="more" href="{{ route('portal.forum.create') }}">@icon('upload') {{ __('Share your work') }}</a></div>
        @if($threads->count())
            <div class="feed compact">@foreach($threads as $t) @include('portal.partials.fcard') @endforeach</div>
        @else
            <div class="empty">@icon('chat'){{ __('No discussions yet. Be the first to share!') }}</div>
        @endif
    </div>
    <div>
        <div class="head-row"><h2 class="h-sec">@icon('shield') {{ __('Facts & policy') }}</h2><a class="more" href="{{ route('knowledge.index') }}">{{ __('See all') }} @icon('arrow')</a></div>
        <div class="mini">
            @forelse($facts as $f)
                <a href="{{ route('knowledge.show', $f) }}"><span class="ic" style="--c:{{ $f->type === 'factcheck' ? $f->verdict_color : '#0f8b8d' }}">@icon($f->type_icon)</span>
                    <span>{{ $f->tr('title') }}<small class="muted" style="display:block">{{ __($f->type_label) }}</small></span></a>
            @empty
                <p class="muted">{{ __('Articles will appear here.') }}</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
