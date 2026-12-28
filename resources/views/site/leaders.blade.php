@extends('layouts.site')
@section('title', __('Leaders'))

@section('content')
@php($chief = $leaders->first())
<section class="phead">
    <div class="container rise">
        <h1>{{ __('Our leaders') }}</h1>
        <p class="sub">{{ __('The people working with you in every district.') }}</p>
    </div>
</section>
@if($chief)
<section class="section dark">
    <div class="container voice">
        <div class="portrait" data-reveal="zoom">@if($chief->photo_url)<img src="{{ $chief->photo_url }}" alt="{{ $chief->tr('name') }}">@else<span class="logo-card"><img src="{{ site_image('logo', 'ntk-emblem.png') }}" alt=""></span>@endif</div>
        <div data-reveal>
            <span class="eyebrow">{{ $chief->tr('designation') }}</span>
            <h2 style="font-size:clamp(2.2rem,4.6vw,3.6rem);font-weight:800">{{ $chief->tr('name') }}</h2>
            @if($chief->quote)<blockquote style="font-size:1.5rem">“{{ $chief->quote }}”</blockquote>@endif
            <div class="prose" style="color:rgba(255,255,255,.8)">{!! nl2br(e($chief->tr('bio'))) !!}</div>
        </div>
    </div>
</section>
@endif
@if($leaders->count() > 1)
<section class="section">
    <div class="container people">
        @foreach($leaders->skip(1) as $l)
            <div class="person" data-reveal style="--d: {{ $loop->index % 4 }}">
                <div class="ph">@if($l->photo_url)<img src="{{ $l->photo_url }}" alt="{{ $l->tr('name') }}">@else{{ $l->initials }}@endif</div>
                <h3>{{ $l->tr('name') }}</h3>
                <div class="role">{{ $l->tr('designation') }}</div>
                @if($l->region)<div class="muted">{{ $l->region }}</div>@endif
            </div>
        @endforeach
    </div>
</section>
@elseif(!$chief)
<section class="section"><div class="container"><div class="empty">@icon('people'){{ __('Coming soon.') }}</div></div></section>
@endif
@endsection
