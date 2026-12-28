@extends('layouts.site')
@section('title', __('Schemes'))

@section('content')
<section class="phead">
    <div class="container rise">
        <h1>{{ __('Our schemes') }}</h1>
        <p class="sub">{{ __('Pick a topic, or pick who you are — we will show the schemes made for you.') }}</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="container">
        <div class="filterbar">
            <div class="chips">
                <a href="{{ route('schemes.index', request()->only('q', 'for')) }}" class="chip {{ !$active ? 'on' : '' }}"><span class="ic">@icon('scroll')</span>{{ __('All') }}</a>
                @foreach($topics as $t)
                    <a href="{{ route('schemes.index', ['category' => $t->slug] + request()->only('q', 'for')) }}" class="chip {{ $active === $t->slug ? 'on' : '' }}" style="--c: {{ $t->color }}"><span class="ic">@icon($t->icon)</span>{{ $t->tr('name') }}</a>
                @endforeach
            </div>
            <div class="row">
                <div class="for-row">
                    <span>{{ __('I am') }}:</span>
                    @foreach(\App\Support\Audience::ALL as $key => $a)
                        <a class="chip {{ $for === $key ? 'on' : '' }}" style="--c:#18a04f" href="{{ route('schemes.index', ['for' => $for === $key ? null : $key] + request()->only('q', 'category')) }}"><span class="ic">@icon($a[2])</span>{{ \App\Support\Audience::label($key) }}</a>
                    @endforeach
                </div>
                <form class="search" method="get" role="search">
                    @icon('search')
                    @foreach(request()->only('category', 'for') as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
                    <label class="sr-only" for="q">{{ __('Search schemes') }}</label>
                    <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search schemes') }}…">
                    <button class="btn btn-sm">{{ __('Search') }}</button>
                </form>
            </div>
        </div>

        @if($schemes->count())
            <div class="grid">@foreach($schemes as $scheme) @include('partials.scheme-card') @endforeach</div>
            {{ $schemes->links() }}
        @else
            <div class="empty">@icon('search'){{ __('No schemes found. Try another topic.') }}</div>
        @endif
    </div>
</section>
@endsection
