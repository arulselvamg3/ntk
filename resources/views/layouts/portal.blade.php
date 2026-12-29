{{-- IT Wing cadre portal: the public site's header and footer, a short page head and the portal tabs. --}}
@extends('layouts.site')
@section('body_class', 'portal')

@section('content')
@php
    $me = auth('cadre')->user();
    $tabs = [
        ['portal.dashboard', 'grid', __('My desk'), 'portal.dashboard'],
        ['portal.updates', 'mic', __('Updates'), 'portal.updates'],
        ['portal.library', 'folder', __('Library'), 'portal.library*'],
        ['knowledge.index', 'shield', __('Facts & policy'), 'knowledge.*'],
        ['portal.forum', 'chat', __('Forum'), ['portal.forum', 'portal.forum.board', 'portal.forum.create', 'portal.forum.thread']],
        ['portal.cadres', 'people', __('Cadres'), 'portal.cadres'],
        ['portal.suggestions', 'bulb', __('Suggestions'), 'portal.suggestions*'],
        ['portal.profile', 'user', __('Profile'), 'portal.profile*'],
    ];
@endphp
<section class="phead slim" style="--c:#0f8b8d">
    <div class="container rise">
        <div class="p-who">
            <span class="avatar">{{ $me->initial }}</span>
            <span><b>{{ $me->name }}</b> @include('portal.partials.level', ['c' => $me])<small>{{ __('IT Wing portal') }}@if($me->district) · {{ $me->district }}@endif</small></span>
            <form method="post" action="{{ route('portal.logout') }}" class="p-out">@csrf<button class="tool" type="submit">@icon('logout') <span>{{ __('Sign out') }}</span></button></form>
        </div>
        <h1>@yield('heading')</h1>
        @hasSection('sub')<p class="sub">@yield('sub')</p>@endif
    </div>
</section>
<nav class="page-tabs ptabs" aria-label="{{ __('Portal menu') }}">
    <div class="container">
        @foreach($tabs as [$route, $icon, $label, $match])
            <a href="{{ route($route) }}" class="{{ request()->routeIs(...(array) $match) ? 'on' : '' }}">@icon($icon)<span>{{ $label }}</span></a>
        @endforeach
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
