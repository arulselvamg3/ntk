@extends('layouts.portal')
@section('title', __('My desk'))
@section('heading', __('Vanakkam, :name', ['name' => \Illuminate\Support\Str::before($cadre->name, ' ')]))
@section('sub', __('Pick a verified resource, make your reel or short, and share the link with the team.'))

@section('portal')
<div class="pstats">
    <a href="{{ route('portal.library') }}"><span class="ic" style="--c:#0f8b8d">@icon('download')</span><b>{{ $mine['downloads'] }}</b><small>{{ __('Resources I downloaded') }}</small></a>
    <a href="{{ route('portal.forum', ['mine' => 1]) }}"><span class="ic" style="--c:#e3241b">@icon('film')</span><b>{{ $mine['threads'] }}</b><small>{{ __('Things I shared') }}</small></a>
    <a href="{{ route('portal.forum') }}"><span class="ic" style="--c:#3f51b5">@icon('chat')</span><b>{{ $mine['replies'] }}</b><small>{{ __('My replies') }}</small></a>
    <a href="{{ route('portal.suggestions') }}"><span class="ic" style="--c:#e08e00">@icon('bulb')</span><b>{{ $mine['suggestions'] }}</b><small>{{ __('My suggestions') }}</small></a>
</div>

<div class="steps-row">
    <div><span class="n">1</span><b>{{ __('Pick') }}</b><small>{{ __('a verified video, image or fact from the library') }}</small></div>
    <div><span class="n">2</span><b>{{ __('Create') }}</b><small>{{ __('your reel, short or post in your own style') }}</small></div>
    <div><span class="n">3</span><b>{{ __('Share') }}</b><small>{{ __('the published link in the forum and support others') }}</small></div>
</div>

@if($updates->count())
    <div class="head-row"><h2 class="h-sec">@icon('mic') {{ __('Official updates') }}</h2><a class="more" href="{{ route('portal.updates') }}">{{ __('See all') }} @icon('arrow')</a></div>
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
