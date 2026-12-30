{{-- IT Wing cadre portal: the public site's header and footer, a short page head and the portal tabs. --}}
@extends('layouts.site')
@section('body_class', 'portal')

@section('content')
@php
    $me = auth('cadre')->user();
    $officialPost = isset($thread) && $thread instanceof \App\Models\ForumThread && $thread->isOfficial(); // official posts belong under Party news
    // plain tabs in the order of the daily work: news, the day's videos, cadres' reels, talk; cadres, suggestions and profile live in the name menu at the top
    $tabs = [
        ['portal.dashboard', 'grid', __('My dashboard'), 'portal.dashboard'],
        ['portal.updates', 'mic', __('Party news'), $officialPost ? 'portal.forum.thread' : 'portal.updates'],
        ['portal.library.calendar', 'calendar', __('Videos & files'), 'portal.library*'],
        ['portal.feed', 'film', __('Feed'), 'portal.feed'],
        ['portal.forum', 'chat', __('Discuss'), $officialPost ? ['portal.forum', 'portal.forum.board'] : ['portal.forum', 'portal.forum.board', 'portal.forum.thread']],
    ];
@endphp
<section class="phead slim" style="--c:#0f8b8d">
    <div class="container rise">
        <h1>@yield('heading')</h1>
        @hasSection('sub')<p class="sub">@yield('sub')</p>@endif
    </div>
</section>
<nav class="page-tabs ptabs" aria-label="{{ __('Portal menu') }}">
    <div class="container">
        @foreach($tabs as [$route, $icon, $label, $match])
            <a href="{{ route($route) }}" class="{{ request()->routeIs(...(array) $match) ? 'on' : '' }}">@icon($icon)<span>{{ $label }}</span></a>
        @endforeach
        <a href="{{ route('portal.forum.create') }}" class="newpost {{ request()->routeIs('portal.forum.create') ? 'on' : '' }}">@icon('plus')<span>{{ __('New post') }}</span></a>
    </div>
</nav>
<section class="section psec">
    <div class="container">
        @if(session('success'))<div class="alert">@icon('check') {{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert bad">@icon('info') {{ $errors->first() }}</div>@endif
        @yield('portal')
    </div>
</section>
@endsection
