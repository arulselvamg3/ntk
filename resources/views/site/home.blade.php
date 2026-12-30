@extends('layouts.site')

@section('content')
{{-- ============ HERO: one message, one action ============ --}}
@php
    $banner = \App\Support\Banner::get();
@endphp
<section class="hero {{ $banner ? 'has-video' : '' }}">
    @if($banner)
        <div class="hero-video" style="{{ \App\Support\Banner::style($banner) }}" aria-hidden="true">
            <video data-hero-video muted loop playsinline preload="auto" @if($banner['poster']) poster="{{ $banner['poster'] }}" @endif>
                <source src="{{ $banner['video'] }}" type="video/{{ str_ends_with($banner['video'], '.webm') ? 'webm' : 'mp4' }}">
            </video>
        </div>
        <button type="button" class="hv-toggle" data-hv-toggle aria-pressed="false" aria-label="{{ __('Pause the background video') }}" data-on="{{ __('Pause the background video') }}" data-off="{{ __('Play the background video') }}">
            <svg class="i hv-pause" viewBox="0 0 24 24"><path d="M8 5h3v14H8zM13 5h3v14h-3z" fill="currentColor"/></svg>
            <svg class="i hv-play" viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg>
        </button>
    @elseif($featured)
        <div class="hero-bg" style="background-image:url('{{ $featured->thumb_url }}')"></div>
    @endif
    <div class="container hero-grid">
        <div class="hero-copy rise">
            @if($banner)<span class="hero-kicker"><i></i>{{ site_text('site_name', __('Naam Tamilar Katchi')) }}</span>@endif
            <h1>{!! site_text('hero_title', __('Our schemes.<br>Your <span class="grad-text">future.</span>')) !!}</h1>
            <p class="lead">{{ site_text('hero_subtitle', __('Simple videos and pictures that explain what we will do for you, your family and your village.')) }}</p>
            <div class="hero-cta">
                @if($featured)
                    <button class="btn btn-gold" data-hero-watch data-video="{{ $featured->youtube_id }}" data-title="{{ $featured->tr('title') }}">
                        <svg class="i" viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg> {{ __('Watch now') }}
                    </button>
                    <a href="#road" class="btn btn-glass">{{ __('See the schemes') }} @icon('arrow')</a>
                @else
                    <a href="#road" class="btn btn-gold">{{ __('See the schemes') }} @icon('arrow')</a>
                @endif
            </div>
        </div>

        <div class="hero-media">
            @if($featured)
                <div class="hslider" data-hslider aria-roledescription="carousel" aria-label="{{ __('Featured videos') }}">
                    <div class="hslides">
                        @foreach($slides as $i => $v)
                            <button class="screen {{ $i === 0 ? 'on' : '' }}" style="background-image:url('{{ $v->thumb_url }}')" data-video="{{ $v->youtube_id }}" data-title="{{ $v->tr('title') }}" data-thumb="{{ $v->thumb_url }}"
                                aria-label="{{ __('Play video') }}: {{ $v->tr('title') }}" @if($i) tabindex="-1" aria-hidden="true" @endif>
                                <span class="playbtn"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
                                <span class="cap"><small>{{ $v->type_label_tr }}</small><b>{{ $v->tr('title') }}</b></span>
                            </button>
                        @endforeach
                    </div>
                    @if($slides->count() > 1)
                        <div class="hctl">
                            <button class="hnav" data-prev aria-label="{{ __('Previous') }}">@icon('back')</button>
                            <div class="hdots">
                                @foreach($slides as $i => $v)<button class="{{ $i === 0 ? 'on' : '' }}" data-go="{{ $i }}" aria-label="{{ $i + 1 }} / {{ $slides->count() }}"></button>@endforeach
                            </div>
                            <button class="hnav" data-next aria-label="{{ __('Next') }}">@icon('arrow')</button>
                        </div>
                    @endif
                </div>
            @else
                <div class="symbol-card">
                    <img src="{{ site_image('symbol', 'election-symbol.jpg') }}" alt="{{ __('Election symbol') }}">
                    <span>{{ __('Our symbol') }}<b>{{ site_text('symbol_name', __('Farmer')) }}</b></span>
                </div>
            @endif
        </div>
    </div>

    @if($stops->count())
    <div class="container topic-rail">
        <span class="rail-label">{{ __('Choose a topic') }}</span>
        <div class="rail">
            @foreach($stops as $t)
                <a href="{{ route('topic', $t) }}" style="--c: {{ $t->color }}"><span class="ic">@icon($t->icon)</span>{{ $t->tr('name') }}</a>
            @endforeach
        </div>
    </div>
    @endif
</section>

{{-- ============ THE ROAD: scroll to travel through every topic ============ --}}
<section class="section road-section" id="road">
    <div class="container">
        <div class="road">
            <svg class="road-svg" aria-hidden="true">
                <defs><linearGradient id="roadGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffb400"/><stop offset=".5" stop-color="#e3241b"/><stop offset="1" stop-color="#18a04f"/></linearGradient></defs>
                <path class="edge"/><path class="asphalt"/><path class="lane"/><path class="glow-halo"/><path class="glow"/>
            </svg>
            <div class="traveller"><img src="{{ site_image('symbol', 'election-symbol.jpg') }}" alt=""></div>

            <div class="road-start"><span class="flag">@icon('pin') {{ __('Start here') }}</span></div>

            @forelse($stops as $t)
                @php($v = $t->topVideos->first())
                <div class="stop {{ $loop->even ? 'right' : '' }}" style="--c: {{ $t->color }}">
                    <div class="milestone">@icon($t->icon)<span class="num">{{ $loop->iteration }}</span></div>
                    <article class="card">
                        @php($hasPic = $v || $t->topImages->first() || $t->topSchemes->first()?->image_url)
                        <div class="card-media {{ $hasPic ? '' : 'is-art' }}">
                            @if($v)
                                <button class="thumbbtn" data-video="{{ $v->youtube_id }}" data-title="{{ $v->tr('title') }}" aria-label="{{ __('Play video') }}: {{ $v->tr('title') }}">
                                    <img src="{{ $v->thumb_url }}" alt="" loading="lazy">
                                    <span class="playbtn"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
                                </button>
                            @elseif($t->topImages->first())
                                <img src="{{ $t->topImages->first()->url }}" alt="" loading="lazy">
                            @elseif($t->topSchemes->first()?->image_url)
                                <img src="{{ $t->topSchemes->first()->image_url }}" alt="" loading="lazy">
                            @else
                                <div class="art">@icon($t->icon)</div>
                            @endif
                            @if($t->topImages->count() > 1)
                                <div class="strip3">@foreach($t->topImages->skip($v ? 0 : 1)->take(3) as $im)<img src="{{ $im->url }}" alt="" loading="lazy">@endforeach</div>
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="card-tag">
                                @icon($t->icon)
                                <span class="count">{{ $t->scheme_total }} {{ __('schemes') }}@if($t->video_total) · {{ $t->video_total }} {{ __('videos') }}@endif</span>
                            </div>
                            <h3>{{ $t->tr('name') }}</h3>
                            @if($t->topSchemes->count())
                                <ul class="links">
                                    @foreach($t->topSchemes as $s)
                                        <li><a href="{{ route('schemes.show', $s) }}">{{ $s->tr('title') }} @icon('arrow')</a></li>
                                    @endforeach
                                </ul>
                            @endif
                            <div class="card-actions">
                                @if($v)
                                    <button class="btn btn-sm" data-video="{{ $v->youtube_id }}" data-title="{{ $v->tr('title') }}">@icon('play') {{ __('Play') }}</button>
                                @endif
                                <a class="btn btn-sm btn-line" href="{{ route('topic', $t) }}">{{ __('See everything') }} @icon('arrow')</a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="empty" style="position:relative;z-index:2">@icon('scroll'){{ __('Topics and schemes will appear here once added.') }}</div>
            @endforelse

            <div class="road-end"><span class="flag">@icon('vote') {{ __('Destination: a better Tamil Nadu') }}</span></div>
        </div>
    </div>
</section>

{{-- ============ VIDEO REELS ============ --}}
<section class="section dark">
    <div class="container">
        <div class="head">
            <div data-reveal>
                <span class="eyebrow">{{ __('Watch & share') }}</span>
                <h2>{{ __('Latest videos and speeches') }}</h2>
            </div>
            <div class="arrows">
                <button class="arrow" data-slide="reels" data-dir="prev" aria-label="{{ __('Previous') }}">@icon('back')</button>
                <button class="arrow" data-slide="reels" data-dir="next" aria-label="{{ __('Next') }}">@icon('arrow')</button>
                <a class="btn btn-glass" href="{{ route('videos.index') }}">{{ __('All videos') }}</a>
            </div>
        </div>
        @if($reels->count())
            <div class="reels" id="reels">
                @foreach($reels as $video) @include('partials.reel') @endforeach
            </div>
        @else
            <div class="empty">@icon('play'){{ __('Videos will appear here once added from the admin panel.') }}</div>
        @endif
    </div>
</section>

{{-- ============ PHOTOS ============ --}}
@if($images->count())
<section class="section">
    <div class="container">
        <div class="head" data-reveal>
            <div><span class="eyebrow">{{ __('On the ground') }}</span><h2>{{ __('With the people, every day') }}</h2></div>
            <a class="btn btn-line" href="{{ route('gallery') }}">{{ __('All photos') }} @icon('arrow')</a>
        </div>
        <div class="bento" data-gallery>
            @foreach($images->take(7) as $img)
                <a href="{{ $img->url }}" data-lightbox data-caption="{{ $img->caption ?? $img->title }}" data-reveal="zoom" style="--d: {{ $loop->index }}">
                    <img src="{{ $img->url }}" alt="{{ $img->caption ?? $img->title }}" loading="lazy">
                    @if($img->caption)<figcaption>{{ $img->caption }}</figcaption>@endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ VOTE FOR THE SYMBOL ============ --}}
<section class="section vote">
    <div class="container">
        <div class="symbol" data-reveal="zoom">
            <img src="{{ site_image('symbol', 'election-symbol.jpg') }}" alt="{{ __('Election symbol') }}: {{ site_text('symbol_name', __('Farmer')) }}">
            <span class="symbol-name">{{ site_text('symbol_name', __('Farmer')) }}</span>
        </div>
        <div data-reveal>
            <span class="eyebrow">{{ __('Election day') }}</span>
            <h2>{{ __('Look for this symbol. Press the button next to it.') }}</h2>
            <p>{{ __('Our symbol is the Farmer. Remember the picture. It is all you need on voting day.') }}</p>
            <ol class="steps">
                <li><span class="n">1</span><b>{{ __('Go to your booth') }}</b><small>{{ __('Carry your voter ID card') }}</small></li>
                <li><span class="n">2</span><b>{{ __('Find the Farmer') }}</b><small>{{ __('Look for this picture on the machine') }}</small></li>
                <li><span class="n">3</span><b>{{ __('Press the blue button') }}</b><small>{{ __('Next to the Farmer symbol') }}</small></li>
            </ol>
        </div>
    </div>
</section>

{{-- ============ QUOTE: simple text ============ --}}
<section class="quote-band">
    <div class="container" data-reveal>
        @if($leader?->quote)
            <blockquote>{{ $leader->quote }}</blockquote>
            <p class="by"><b>{{ $leader->tr('name') }}</b>@if($leader->tr('designation')) · {{ $leader->tr('designation') }}@endif</p>
        @else
            <blockquote>பிறப்பொக்கும் எல்லா உயிர்க்கும் சிறப்பொவ்வா<br>செய்தொழில் வேற்றுமை யான்</blockquote>
            <p class="by"><b>{{ __('Thirukkural 972') }}</b> · {{ __('All lives are equal by birth.') }}</p>
        @endif
    </div>
</section>

{{-- ============ JOIN ============ --}}
<section class="section">
    <div class="container">
        <div class="join" data-reveal="zoom">
            <div>
                <h2>{{ __('Spread the facts with us.') }}</h2>
                <p>{{ __('Sign up for the IT Wing portal: get verified videos and facts, share your reels and discuss with other cadres.') }}</p>
            </div>
            <div class="join-actions">
                @if(auth('cadre')->check())
                    <a class="btn btn-gold" href="{{ route('portal.dashboard') }}">@icon('grid') {{ __('My portal') }}</a>
                @else
                    <a class="btn btn-gold" href="{{ route('portal.register') }}">@icon('user') {{ __('Sign up') }}</a>
                    <a class="btn btn-glass" href="{{ route('portal.login') }}">@icon('key') {{ __('Login') }}</a>
                @endif
                @if(!empty($site['whatsapp']))<a class="btn btn-glass" href="https://wa.me/{{ preg_replace('/\D/', '', $site['whatsapp']) }}" target="_blank" rel="noopener">@icon('whatsapp') {{ __('Message on WhatsApp') }}</a>@endif
                @if(!empty($site['phone']))<a class="btn btn-glass" href="tel:{{ $site['phone'] }}">@icon('phone') {{ __('Call us') }}</a>@endif
            </div>
        </div>
    </div>
</section>
@endsection
