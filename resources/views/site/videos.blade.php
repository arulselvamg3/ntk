@extends('layouts.site')
@section('title', __('Videos'))

@section('content')
<section class="phead">
    <div class="container rise">
        <h1>{{ __('Videos & speeches') }}</h1>
        <p class="sub">{{ __('Tap any video to play it. Schemes explained simply, and speeches on real solutions.') }}</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="container">
        <div class="filterbar">
            <div class="row">
                <nav class="seg" aria-label="{{ __('Video type') }}">
                    <a href="{{ route('videos.index', request()->only('topic')) }}" class="{{ !$type ? 'on' : '' }}">{{ __('All') }}</a>
                    <a href="{{ route('videos.index', ['type' => 'explanation'] + request()->only('topic')) }}" class="{{ $type === 'explanation' ? 'on' : '' }}">@icon('scroll') {{ __('Schemes explained') }}</a>
                    <a href="{{ route('videos.index', ['type' => 'speech'] + request()->only('topic')) }}" class="{{ $type === 'speech' ? 'on' : '' }}">@icon('mic') {{ __('Speeches') }}</a>
                </nav>
            </div>
            <div class="chips">
                <a href="{{ route('videos.index', request()->only('type')) }}" class="chip {{ !$topic ? 'on' : '' }}"><span class="ic">@icon('play')</span>{{ __('Every topic') }}</a>
                @foreach($topics as $t)
                    <a href="{{ route('videos.index', ['topic' => $t->slug] + request()->only('type')) }}" class="chip {{ $topic?->id === $t->id ? 'on' : '' }}" style="--c: {{ $t->color }}"><span class="ic">@icon($t->icon)</span>{{ $t->tr('name') }}</a>
                @endforeach
            </div>
        </div>

        @if($videos->count())
            <div class="vgrid">@foreach($videos as $video) @include('partials.reel') @endforeach</div>
            {{ $videos->links() }}
        @else
            <div class="empty">@icon('play'){{ __('No videos here yet.') }}</div>
        @endif
    </div>
</section>
@endsection
