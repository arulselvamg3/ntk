@extends('layouts.site')
@section('title', $category->tr('name'))

@section('content')
<section class="phead" style="--c: {{ $category->color }}">
    <div class="container topic-head">
        <div class="rise">
            <a class="crumb" href="{{ route('home') }}#road">@icon('back') {{ __('Back to the journey') }}</a>
            <h1>{{ $category->tr('name') }}</h1>
            <p class="sub">{{ $schemes->count() }} {{ __('schemes') }} · {{ $videos->count() }} {{ __('videos') }} · {{ $images->count() }} {{ __('photos') }}</p>
        </div>
        <div class="big-ic">@icon($category->icon)</div>
    </div>
</section>

<div class="page-tabs">
    <div class="container">
        @foreach($topics as $t)
            <a class="chip {{ $t->id === $category->id ? 'on' : '' }}" href="{{ route('topic', $t) }}" style="--c: {{ $t->color }}"><span class="ic">@icon($t->icon)</span>{{ $t->tr('name') }}</a>
        @endforeach
    </div>
</div>

@if($videos->count())
<section class="section dark" style="padding-block:72px">
    <div class="container">
        <div class="head"><div data-reveal><span class="eyebrow">{{ __('Watch') }}</span><h2>{{ __('Videos on this topic') }}</h2></div>
            @if($videos->count() > 3)<div class="arrows"><button class="arrow" data-slide="topic-reels" data-dir="prev" aria-label="{{ __('Previous') }}">@icon('back')</button><button class="arrow" data-slide="topic-reels" data-dir="next" aria-label="{{ __('Next') }}">@icon('arrow')</button></div>@endif
        </div>
        <div class="reels" id="topic-reels">@foreach($videos as $video) @include('partials.reel') @endforeach</div>
    </div>
</section>
@endif

<section class="section">
    <div class="container">
        <div class="head" data-reveal><div><span class="eyebrow">{{ __('Read') }}</span><h2>{{ __('Schemes') }}</h2></div></div>
        @if($schemes->count())
            <div class="grid">@foreach($schemes as $scheme) @include('partials.scheme-card') @endforeach</div>
        @else
            <div class="empty">@icon('scroll'){{ __('No schemes in this topic yet.') }}</div>
        @endif
    </div>
</section>

@if($images->count())
<section class="section mist">
    <div class="container">
        <div class="head" data-reveal><div><span class="eyebrow">{{ __('See') }}</span><h2>{{ __('Photos') }}</h2></div></div>
        <div class="masonry" data-gallery>
            @foreach($images as $img)
                <a href="{{ $img->url }}" data-lightbox data-caption="{{ $img->caption ?? $img->title }}"><img src="{{ $img->url }}" alt="{{ $img->caption ?? $img->title }}" loading="lazy">@if($img->caption)<figcaption>{{ $img->caption }}</figcaption>@endif</a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($next && $next->id !== $category->id)
<section class="section" style="padding-top:0">
    <div class="container">
        <a class="join" href="{{ route('topic', $next) }}" style="background: {{ $next->color }}" data-reveal="zoom">
            <div><span class="eyebrow" style="color:#fff">{{ __('Next stop') }}</span><h2>{{ $next->tr('name') }}</h2></div>
            <div class="join-actions"><span class="btn btn-white">{{ __('Continue the journey') }} @icon('arrow')</span></div>
        </a>
    </div>
</section>
@endif
@endsection
