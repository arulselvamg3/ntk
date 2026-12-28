@extends('layouts.site')
@section('title', $video->tr('title'))
@section('description', \Illuminate\Support\Str::limit($video->tr('description'), 160))
@section('og_image', $video->thumb_url)

@section('content')
<section class="phead" style="padding-bottom:40px">
    <div class="container rise">
        <a class="crumb" href="{{ route('videos.index', ['type' => $video->type]) }}">@icon('back') {{ __('All videos') }}</a>
        <h1>{{ $video->tr('title') }}</h1>
        <p class="sub">
            {{ $video->type_label_tr }}
            @if($video->speaker) · {{ $video->speaker }}@endif
            @if($video->event) · {{ $video->event }}@endif
            @if($video->recorded_on) · {{ $video->recorded_on->translatedFormat('d M Y') }}@endif
        </p>
    </div>
</section>

<section class="section" style="padding-top:40px">
    <div class="container detail">
        <article>
            <button class="player" style="background-image:url('{{ $video->thumb_url }}')" data-video="{{ $video->youtube_id }}" data-title="{{ $video->tr('title') }}" aria-label="{{ __('Play video') }}">
                <span class="playbtn"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
            </button>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:28px">
                <a class="abtn share" data-share href="https://wa.me/?text={{ urlencode($video->tr('title').' — '.url()->current()) }}" target="_blank" rel="noopener"><span class="ic">@icon('whatsapp')</span>{{ __('Share on WhatsApp') }}</a>
            </div>
            @if(count($video->trLines('solutions')))
                <h2 class="h-sec">@icon('check') {{ __('Solutions in this video') }}</h2>
                <ul class="benefits">@foreach($video->trLines('solutions') as $s)<li data-reveal style="--d: {{ $loop->index }}"><span class="tick">@icon('check')</span>{{ $s }}</li>@endforeach</ul>
            @endif
            @if($video->tr('description'))
                <div class="prose" style="margin-top:28px">{!! nl2br(e($video->tr('description'))) !!}</div>
            @endif
        </article>
        <aside class="aside">
            @if($video->scheme)
                <a class="doc" href="{{ route('schemes.show', $video->scheme) }}"><span class="ic">@icon('scroll')</span><span>{{ $video->scheme->tr('title') }}<small>{{ __('Read the scheme') }}</small></span></a>
            @endif
            @if($more->count())
                <div class="panel">
                    <h3>@icon('play') {{ __('Watch next') }}</h3>
                    <div class="mini">
                        @foreach($more as $m)<a href="{{ route('videos.show', $m) }}"><img src="{{ $m->thumb_url }}" alt="">{{ $m->tr('title') }}</a>@endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>
</section>
@endsection
