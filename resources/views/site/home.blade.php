@extends('layouts.site')

@section('content')
{{-- ============ HERO: one tap to watch ============ --}}
<section class="hero">
    @if($featured)<div class="hero-bg" style="background-image:url('{{ $featured->thumb_url }}')"></div>@endif
    <div class="container">
        <div class="rise">
            <span class="pill"><span class="dot">@icon('play')</span> {{ __('Watch · Listen · Read — in Tamil') }}</span>
            <h1>{!! site_text('hero_title', __('Our schemes.<br>Your <span class="grad-text">future.</span>')) !!}</h1>
            <p class="lead">{{ site_text('hero_subtitle', __('Simple videos and pictures that explain what we will do for you, your family and your village.')) }}</p>
            <div class="hero-cta">
                @if($featured)
                    <button class="watch-now" data-video="{{ $featured->youtube_id }}" data-title="{{ $featured->tr('title') }}">
                        <span class="playbtn"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
                        <span><b>{{ __('Watch now') }}</b><small>{{ \Illuminate\Support\Str::limit($featured->tr('title'), 38) }}</small></span>
                    </button>
                @endif
                <a href="#road" class="btn btn-gold">{{ __('Start the journey') }} @icon('arrow')</a>
            </div>
            <div class="stats">
                <div><b data-count="{{ $schemeCount }}">{{ $schemeCount }}</b><span>{{ __('Schemes') }}</span></div>
                @if($videoCount)<div><b data-count="{{ $videoCount }}">{{ $videoCount }}</b><span>{{ __('Videos') }}</span></div>@endif
                <div><b data-count="234">234</b><span>{{ __('Constituencies') }}</span></div>
            </div>
        </div>

        <div class="hero-media">
            @if($featured)
                <button class="screen" style="background-image:url('{{ $featured->thumb_url }}')" data-video="{{ $featured->youtube_id }}" data-title="{{ $featured->tr('title') }}" aria-label="{{ __('Play video') }}: {{ $featured->tr('title') }}">
                    <span class="playbtn"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
                    <span class="cap"><small>{{ $featured->type_label_tr }}</small><b>{{ $featured->tr('title') }}</b></span>
                </button>
            @else
                <a class="screen placeholder" href="{{ route('schemes.index') }}">
                    <span class="logo-card"><img src="{{ site_image('logo', 'ntk-logo.png') }}" alt=""></span>
                </a>
            @endif
            <div class="float a">
                <img src="{{ site_image('symbol', 'election-symbol.jpg') }}" alt="">
                <span>{{ __('Our symbol') }}<small>{{ site_text('symbol_name', __('Farmer')) }}</small></span>
            </div>
            @if($leader)
                <div class="float b"><span class="ic">@icon('mic')</span><span>{{ $leader->tr('name') }}<small>{{ $leader->tr('designation') }}</small></span></div>
            @endif
        </div>
    </div>

    @if($stops->count())
    <div class="topic-rail">
        <div class="container">
            <div class="rail">
                @foreach($stops as $t)
                    <a href="{{ route('topic', $t) }}" style="--c: {{ $t->color }}"><span class="ic">@icon($t->icon)</span>{{ $t->tr('name') }}</a>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</section>

{{-- ============ THE ROAD: scroll to travel through every topic ============ --}}
<section class="section road-section" id="road">
    <div class="container">
        <div class="head" data-reveal style="justify-content:center;text-align:center">
            <div>
                <span class="eyebrow">{{ __('The journey') }}</span>
                <h2>{{ __('Scroll down the road. Stop where it matters to you.') }}</h2>
                <p style="margin-inline:auto">{{ __('Every stop is a part of life — water, farming, schools, health. Tap play to watch, or open it to see every scheme.') }}</p>
            </div>
        </div>

        <div class="road">
            <svg class="road-svg" aria-hidden="true">
                <defs><linearGradient id="roadGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffb400"/><stop offset=".5" stop-color="#e3241b"/><stop offset="1" stop-color="#18a04f"/></linearGradient></defs>
                <path class="edge"/><path class="asphalt"/><path class="lane"/><path class="glow"/>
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
            <p>{{ __('Our symbol is the Farmer. Remember the picture — it is all you need on voting day.') }}</p>
            <ol class="steps">
                <li><span class="n">1</span><b>{{ __('Go to your booth') }}</b><small>{{ __('Carry your voter ID card') }}</small></li>
                <li><span class="n">2</span><b>{{ __('Find the Farmer') }}</b><small>{{ __('Look for this picture on the machine') }}</small></li>
                <li><span class="n">3</span><b>{{ __('Press the blue button') }}</b><small>{{ __('Next to the Farmer symbol') }}</small></li>
            </ol>
        </div>
    </div>
</section>

{{-- ============ LEADER VOICE ============ --}}
@if($leader)
<section class="section dark">
    <div class="container voice">
        <div class="portrait" data-reveal="zoom">
            @if($leader->photo_url)<img src="{{ $leader->photo_url }}" alt="{{ $leader->tr('name') }}">@else<span class="logo-card"><img src="{{ site_image('logo', 'ntk-logo.png') }}" alt=""></span>@endif
        </div>
        <div data-reveal>
            @icon('quote', 'i q')
            @if($leader->quote)
                <blockquote>{{ $leader->quote }}</blockquote>
                <div class="by"><b>{{ $leader->tr('name') }}</b><span>{{ $leader->tr('designation') }}</span></div>
            @else
                <blockquote>பிறப்பொக்கும் எல்லா உயிர்க்கும் சிறப்பொவ்வா<br>செய்தொழில் வேற்றுமை யான்</blockquote>
                <div class="by"><b>{{ __('Thirukkural 972') }}</b><span>{{ __('All lives are equal by birth.') }}</span></div>
            @endif
            <a class="btn btn-glass" style="margin-top:24px" href="{{ route('videos.index', ['type' => 'speech']) }}">@icon('mic') {{ __('Listen to the speeches') }}</a>
        </div>
    </div>
</section>
@endif

{{-- ============ JOIN ============ --}}
<section class="section">
    <div class="container">
        <div class="join" data-reveal="zoom">
            <div>
                <h2>{{ __('Be part of the change.') }}</h2>
                <p>{{ __('Join as a member or volunteer. It takes one minute — just your name and phone number.') }}</p>
            </div>
            <div class="join-actions">
                <a class="btn btn-gold" href="{{ route('join') }}">@icon('hand') {{ __('Join now') }}</a>
                @if(!empty($site['whatsapp']))<a class="btn btn-glass" href="https://wa.me/{{ preg_replace('/\D/', '', $site['whatsapp']) }}" target="_blank" rel="noopener">@icon('whatsapp') {{ __('Message on WhatsApp') }}</a>@endif
                @if(!empty($site['phone']))<a class="btn btn-glass" href="tel:{{ $site['phone'] }}">@icon('phone') {{ __('Call us') }}</a>@endif
            </div>
        </div>
    </div>
</section>
@endsection
