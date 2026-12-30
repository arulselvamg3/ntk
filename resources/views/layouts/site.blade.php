<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@hasSection('title')@yield('title') · @endif{{ site_text('site_name', 'Naam Tamilar Katchi') }}</title>
    <meta name="description" content="@yield('description', site_text('tagline', 'Schemes, videos and solutions for the people'))">
    <meta name="theme-color" content="#110c0d">
    <meta property="og:title" content="@yield('title', site_text('site_name', 'Naam Tamilar Katchi'))">
    <meta property="og:description" content="@yield('description', site_text('tagline', ''))">
    <meta property="og:image" content="@yield('og_image', site_image('logo', 'ntk-emblem.png'))">
    <link rel="icon" href="{{ site_image('symbol', 'election-symbol.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Anek+Tamil:wght@500;600;700;800&family=Mukta+Malar:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <script>document.documentElement.classList.add('js');</script>
    @php($pwaHere = request()->is('portal*') || auth('cadre')->check())
    @if($pwaHere)
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @if(request()->is('portal*'))
            <link rel="manifest" href="{{ route('pwa.manifest', 'portal') }}" crossorigin="use-credentials">
            <meta name="apple-mobile-web-app-capable" content="yes">
            <meta name="mobile-web-app-capable" content="yes">
            <meta name="apple-mobile-web-app-title" content="IT Wing">
            <link rel="apple-touch-icon" href="{{ asset('icons/portal-180.png') }}">
        @endif
        <meta name="ntk-pwa" data-sw="{{ asset('sw.js') }}?app=portal" data-scope="{{ url('portal') }}" data-push="{{ \App\Support\Push::on() && auth('cadre')->check() ? '1' : '0' }}"
            data-key="{{ \App\Support\Push::on() ? \App\Support\WebPush::publicKey() : '' }}" data-sub="{{ route('portal.push.subscribe') }}" data-unsub="{{ route('portal.push.unsubscribe') }}">
    @endif
</head>
<body class="@yield('body_class')">
<a class="skip" href="#main">{{ __('Skip to content') }}</a>

@php($cadreMe = auth('cadre')->user())
<header class="header">
    <div class="container">
        <a class="logo" href="{{ route('home') }}" aria-label="{{ site_text('site_name', 'Naam Tamilar Katchi') }}">
            <span class="logo-mark"><img src="{{ site_image('logo', 'ntk-emblem.png') }}" alt=""></span>
            <span class="logo-name"><b>{{ site_text('site_name', 'Naam Tamilar Katchi') }}</b><small>{{ site_text('tagline') }}</small></span>
        </a>
        <nav class="nav" id="site-nav" aria-label="{{ __('Main menu') }}">
            <button class="nav-close" aria-label="{{ __('Close menu') }}">@icon('close')</button>
            @if($cadreMe)
                <div class="nav-me">
                    <div class="me-id">
                        <span class="avatar">{{ $cadreMe->initial }}</span>
                        <span><b>{{ $cadreMe->name }}</b>@include('portal.partials.level', ['c' => $cadreMe])<small>{{ __('IT Wing portal') }}@if($cadreMe->district) · {{ __($cadreMe->district) }}@endif</small></span>
                    </div>
                    <div class="me-links">
                        @foreach([['portal.dashboard', 'grid', 'My dashboard', 'portal.dashboard'], ['portal.updates', 'mic', 'Party news', 'portal.updates'], ['portal.library.calendar', 'calendar', 'Videos & files', 'portal.library*'], ['portal.feed', 'film', 'Feed', 'portal.feed'], ['portal.forum', 'chat', 'Discuss', 'portal.forum*'], ['portal.cadres', 'people', 'Cadres', 'portal.cadres'], ['portal.suggestions', 'bulb', 'Suggestions', 'portal.suggestions*'], ['portal.profile', 'user', 'Profile', 'portal.profile*']] as [$r, $ic, $l, $m])
                            <a href="{{ route($r) }}" class="{{ request()->routeIs($m) ? 'on' : '' }}">@icon($ic) {{ __($l) }}</a>
                        @endforeach
                        @include('portal.partials.pwa-buttons')
                        <a href="{{ route('portal.forum.create') }}" class="primary">@icon('plus') {{ __('New post') }}</a>
                        <form method="post" action="{{ route('portal.logout') }}">@csrf<button type="submit">@icon('logout') {{ __('Sign out') }}</button></form>
                    </div>
                </div>
            @else
                <div class="nav-me guest">
                    <p>{{ __('Cadres and supporters: sign in to share facts, videos and discuss.') }}</p>
                    <div class="me-links one">
                        <a href="{{ route('portal.login') }}" class="primary">@icon('user') {{ __('Sign in') }}</a>
                    </div>
                </div>
            @endif
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">@icon('home') {{ __('Home') }}</a>
            <a href="{{ route('videos.index') }}" class="{{ request()->routeIs('videos.*') ? 'on' : '' }}">@icon('play') {{ __('Videos') }}</a>
            <a href="{{ route('schemes.index') }}" class="{{ request()->routeIs('schemes.*', 'topic') ? 'on' : '' }}">@icon('scroll') {{ __('Schemes') }}</a>
            <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'on' : '' }}">@icon('image') {{ __('Photos') }}</a>
            <a href="{{ route('leaders') }}" class="{{ request()->routeIs('leaders') ? 'on' : '' }}">@icon('people') {{ __('Leaders') }}</a>
            <a href="{{ route('knowledge.index') }}" class="{{ request()->routeIs('knowledge.*') ? 'on' : '' }}">@icon('shield') {{ __('Facts') }}</a>
            
            @foreach($menuPages as $mp)
                <a href="{{ route('page', $mp) }}" class="extra {{ request()->is('p/'.$mp->slug) ? 'on' : '' }}">@icon('info') {{ $mp->tr('title') }}</a>
            @endforeach
        </nav>
        <div class="tools">
            @if($cadreMe)
                <details class="me-menu">
                    <summary aria-label="{{ __('My account') }}"><span class="avatar sm">{{ $cadreMe->initial }}</span><span class="me-name">{{ \Illuminate\Support\Str::of($cadreMe->name)->before(' ')->limit(12) }}</span>@icon('down')</summary>
                    <div class="me-pop">
                        <div class="me-id">
                            <span class="avatar">{{ $cadreMe->initial }}</span>
                            <span><b>{{ $cadreMe->name }}</b>@include('portal.partials.level', ['c' => $cadreMe])<small>{{ __('IT Wing portal') }}@if($cadreMe->district) · {{ __($cadreMe->district) }}@endif</small></span>
                        </div>
                        <a href="{{ route('portal.dashboard') }}">@icon('grid') {{ __('My dashboard') }}</a>
                        <a href="{{ route('portal.updates') }}">@icon('mic') {{ __('Party news') }}</a>
                        <a href="{{ route('portal.library.calendar') }}">@icon('calendar') {{ __('Videos & files') }}</a>
                        <a href="{{ route('portal.feed') }}">@icon('film') {{ __('Feed') }}</a>
                        <a href="{{ route('portal.forum') }}">@icon('chat') {{ __('Discuss') }}</a>
                        <hr>
                        <a href="{{ route('portal.cadres') }}">@icon('people') {{ __('Cadres') }}</a>
                        <a href="{{ route('portal.suggestions') }}">@icon('bulb') {{ __('Suggestions') }}</a>
                        <a href="{{ route('portal.profile') }}">@icon('user') {{ __('Profile') }}</a>
                        @include('portal.partials.pwa-buttons')
                        <form method="post" action="{{ route('portal.logout') }}">@csrf<button type="submit">@icon('logout') {{ __('Sign out') }}</button></form>
                    </div>
                </details>
            @else
                <a class="btn btn-sm signin" href="{{ route('portal.login') }}">@icon('user') {{ __('Sign in') }}</a>
            @endif
            <a class="tool" href="{{ route('lang', app()->getLocale() === 'ta' ? 'en' : 'ta') }}" title="{{ __('Change language') }}">{{ app()->getLocale() === 'ta' ? 'EN' : 'தமிழ்' }}</a>
            <button class="tool size" data-textsize title="{{ __('Bigger text') }}" aria-label="{{ __('Bigger text') }}">அ+</button>
            <button class="menu-btn" aria-label="{{ __('Open menu') }}" aria-expanded="false" aria-controls="site-nav">@icon('menu')</button>
        </div>
    </div>
</header>
<div class="scrim"></div>

<main id="main">
    @yield('content')
</main>

<footer class="footer">
    <div class="container">
        <div class="cols">
            <div>
                <a class="flogo" href="{{ route('home') }}"><span class="logo-mark"><img src="{{ site_image('logo', 'ntk-emblem.png') }}" alt=""></span><b>{{ site_text('site_name', 'Naam Tamilar Katchi') }}</b></a>
                <p>{{ site_text('about_short') }}</p>
                @include('partials.socials')
            </div>
            <div>
                <h4>{{ __('Watch & read') }}</h4>
                <ul>
                    <li><a href="{{ route('videos.index', ['type' => 'explanation']) }}">{{ __('Schemes explained') }}</a></li>
                    <li><a href="{{ route('videos.index', ['type' => 'speech']) }}">{{ __('Speeches') }}</a></li>
                    <li><a href="{{ route('schemes.index') }}">{{ __('All schemes') }}</a></li>
                    <li><a href="{{ route('gallery') }}">{{ __('Photos') }}</a></li>
                    <li><a href="{{ route('knowledge.index') }}">{{ __('Facts & policy') }}</a></li>
                    <li><a href="{{ route('knowledge.index', ['type' => 'factcheck']) }}">{{ __('Fact checks') }}</a></li>
                </ul>
            </div>
            <div>
                <h4>{{ __('Party') }}</h4>
                <ul>
                    @foreach($menuPages as $mp)<li><a href="{{ route('page', $mp) }}">{{ $mp->tr('title') }}</a></li>@endforeach
                    <li><a href="{{ route('leaders') }}">{{ __('Leaders') }}</a></li>
                    <li><a href="{{ route('contact') }}">{{ __('Contact us') }}</a></li>
                    <li><a href="{{ route('portal.dashboard') }}">{{ __('IT Wing portal') }}</a></li>
                    <li><a href="{{ route('portal.register') }}">{{ __('Register as a cadre') }}</a></li>
                </ul>
            </div>
            <div>
                <h4>{{ __('Reach us') }}</h4>
                <ul class="contact">
                    @if(!empty($site['address']))<li>@icon('pin') <span>{!! nl2br(e($site['address'])) !!}</span></li>@endif
                    @if(!empty($site['phone']))<li>@icon('phone') <a href="tel:{{ $site['phone'] }}">{{ $site['phone'] }}</a></li>@endif
                    @if(!empty($site['email']))<li>@icon('mail') <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li>@endif
                    <li>@icon('arrow') <a href="{{ route('contact') }}">{{ __('Send us a message') }}</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <span>© {{ date('Y') }} {{ site_text('footer_text', site_text('site_name', 'Naam Tamilar Katchi')) }}</span>
            <span>{{ site_text('tagline') }}</span>
        </div>
    </div>
    <div class="tricolor"></div>
</footer>

<nav class="tabbar" aria-label="{{ __('Quick menu') }}">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">@icon('home')<span>{{ __('Home') }}</span></a>
    <a href="{{ route('videos.index') }}" class="{{ request()->routeIs('videos.*') ? 'on' : '' }}">@icon('play')<span>{{ __('Video') }}</span></a>
    <a href="{{ route('schemes.index') }}" class="{{ request()->routeIs('schemes.*', 'topic') ? 'on' : '' }}">@icon('scroll')<span>{{ __('Schemes') }}</span></a>
    <a href="{{ route('knowledge.index') }}" class="{{ request()->routeIs('knowledge.*') ? 'on' : '' }}">@icon('shield')<span>{{ __('Facts') }}</span></a>
    @if($cadreMe)
        <a href="{{ route('portal.dashboard') }}" class="join-tab {{ request()->is('portal*') ? 'on' : '' }}">@icon('grid')<span>{{ __('My portal') }}</span></a>
    @else
        <a href="{{ route('portal.login') }}" class="join-tab {{ request()->is('portal/login', 'portal/register') ? 'on' : '' }}">@icon('user')<span>{{ __('Sign in') }}</span></a>
    @endif
</nav>

<div class="modal" id="video-modal" role="dialog" aria-modal="true" aria-label="{{ __('Video player') }}">
    <div class="title"></div>
    <button class="mclose" aria-label="{{ __('Close') }}">@icon('close')</button>
    <div class="frame"></div>
</div>
<div class="modal lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="{{ __('Photo viewer') }}">
    <button class="mclose" aria-label="{{ __('Close') }}">@icon('close')</button>
    <button class="lbnav prev" aria-label="{{ __('Previous') }}">@icon('back')</button>
    <div><img src="" alt=""><p></p></div>
    <button class="lbnav next" aria-label="{{ __('Next') }}">@icon('arrow')</button>
</div>

<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}"></script>
@if($pwaHere)<script src="{{ asset('js/pwa.js') }}?v={{ filemtime(public_path('js/pwa.js')) }}" defer></script>@endif
@stack('scripts')
</body>
</html>
