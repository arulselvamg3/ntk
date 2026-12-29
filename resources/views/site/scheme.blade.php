@extends('layouts.site')
@php($c = $scheme->category)
@section('title', $scheme->tr('title'))
@section('description', \Illuminate\Support\Str::limit($scheme->tr('summary'), 160))
@if($scheme->image_url)@section('og_image', $scheme->image_url)@endif

@section('content')
<section class="phead" style="--c: {{ $c->color ?? '#e3241b' }}">
    @if($scheme->image_url)<div class="bgimg" style="background-image:url('{{ $scheme->image_url }}')"></div>@endif
    <div class="container rise">
        <a class="crumb" href="{{ $c ? route('topic', $c) : route('schemes.index') }}">@icon('back') {{ $c ? $c->tr('name') : __('All schemes') }}</a>
        <h1>{{ $scheme->tr('title') }}</h1>
        @if(app()->getLocale() === 'ta' && $scheme->title_ta && $scheme->title)<p class="sub">{{ $scheme->title }}</p>@endif
    </div>
</section>

{{-- The four ways in: watch, listen, read, share --}}
<div class="actbar">
    <div class="container">
        @if($scheme->embed_url)
            <button class="abtn" data-video="{{ \App\Support\YouTube::id($scheme->video_url) }}" data-title="{{ $scheme->tr('title') }}"><span class="ic">@icon('play')</span>{{ __('Watch') }}</button>
        @endif
        <button class="abtn listen" data-listen="listen-text" @if($scheme->audio) data-audio="scheme-audio" @endif data-stop="{{ __('Stop') }}" data-unsupported="{{ __('Sorry, your phone cannot read aloud. Please watch the video.') }}"><span class="ic">@icon('listen')</span><span class="lbl">{{ __('Listen') }}</span></button>
        @if($scheme->document)
            <a class="abtn read" href="{{ $scheme->document_url }}" target="_blank" rel="noopener"><span class="ic">@icon('download')</span>{{ __('Read PDF') }}</a>
        @else
            <a class="abtn read" href="#read"><span class="ic">@icon('read')</span>{{ __('Read') }}</a>
        @endif
        <a class="abtn share" data-share href="https://wa.me/?text={{ urlencode($scheme->tr('title').' — '.url()->current()) }}" target="_blank" rel="noopener"><span class="ic">@icon('whatsapp')</span>{{ __('Share') }}</a>
    </div>
</div>
@if($scheme->audio)<audio id="scheme-audio" src="{{ $scheme->audio_url }}" preload="none"></audio>@endif

<section class="section" style="padding-top:48px">
    <div class="container detail">
        <article id="listen-text">
            @if($scheme->embed_url)
                <button class="player" style="background-image:url('{{ $scheme->image_url }}')" data-video="{{ \App\Support\YouTube::id($scheme->video_url) }}" data-title="{{ $scheme->tr('title') }}" aria-label="{{ __('Play video') }}">
                    <span class="playbtn"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
                    <span class="lbl">@icon('play') {{ __('Watch the explanation') }}</span>
                </button>
            @endif

            @if($scheme->tr('summary'))<p class="lede" data-reveal>{{ $scheme->tr('summary') }}</p>@endif

            @if(count($scheme->audiences))
                <h2 class="h-sec" data-reveal>@icon('people') {{ __('Who is this for?') }}</h2>
                <div class="for-whom">
                    @foreach($scheme->audiences as $a)<span data-reveal style="--d: {{ $loop->index }}">@icon(\App\Support\Audience::icon($a)) {{ \App\Support\Audience::label($a) }}</span>@endforeach
                </div>
            @endif

            @if(count($scheme->trLines('benefits')))
                <h2 class="h-sec" data-reveal>@icon('check') {{ __('What you get') }}</h2>
                <ul class="benefits">
                    @foreach($scheme->trLines('benefits') as $b)<li data-reveal style="--d: {{ $loop->index }}"><span class="tick">@icon('check')</span>{{ $b }}</li>@endforeach
                </ul>
            @endif

            @if($scheme->tr('body'))
                <h2 class="h-sec" id="read" data-reveal>@icon('read') {{ __('In detail') }}</h2>
                <div class="prose" data-reveal>{!! $scheme->tr('body') !!}</div>
            @endif

            @if($scheme->images->count())
                <h2 class="h-sec">@icon('image') {{ __('Photos') }}</h2>
                <div class="masonry" data-gallery>
                    @foreach($scheme->images as $img)
                        <a href="{{ $img->url }}" data-lightbox data-caption="{{ $img->caption ?? $img->title }}"><img src="{{ $img->url }}" alt="{{ $img->caption ?? $img->title }}" loading="lazy"></a>
                    @endforeach
                </div>
            @endif
        </article>

        <aside class="aside">
            @if($scheme->document)
                <a class="doc" href="{{ $scheme->document_url }}" target="_blank" rel="noopener"><span class="ic">@icon('download')</span><span>{{ __('Download the full document') }}<small>PDF</small></span></a>
            @endif
            @if($scheme->videos->count())
                <div class="panel">
                    <h3>@icon('play') {{ __('More videos') }}</h3>
                    <div class="mini">
                        @foreach($scheme->videos as $v)
                            <a href="{{ route('videos.show', $v) }}" data-video="{{ $v->youtube_id }}" data-title="{{ $v->tr('title') }}"><img src="{{ $v->thumb_url }}" alt="">{{ $v->tr('title') }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
            @if($related->count())
                <div class="panel">
                    <h3>{{ __('Related schemes') }}</h3>
                    <div class="mini">
                        @foreach($related as $r)
                            <a href="{{ route('schemes.show', $r) }}" style="--c: {{ $r->category->color ?? '#e3241b' }}"><span class="ic">@icon($r->category->icon ?? 'scroll')</span>{{ $r->tr('title') }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="panel red">
                <h3>@icon('hand') {{ __('Support this scheme') }}</h3>
                <p>{{ __('Share it with your family and friends and help it reach every village.') }}</p>
                <a class="btn btn-gold" href="https://wa.me/?text={{ urlencode($scheme->tr('title').' — '.url()->current()) }}" target="_blank" rel="noopener">@icon('whatsapp') {{ __('Share on WhatsApp') }}</a>
            </div>
        </aside>
    </div>
</section>
@endsection
