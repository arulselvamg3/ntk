@extends('layouts.portal')
@section('title', __('Library'))
@section('heading', __('Resource library'))
@section('sub', __('Every file here is checked by the IT Wing. Use it freely for the party’s work — the facts must stay the same, your style can be your own.'))

@section('portal')
<div class="libbar">
    @include('portal.library.views')
    <form class="search" role="search">
        @icon('search')
        @foreach(request()->only(['kind', 'topic']) as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search the library') }}" aria-label="{{ __('Search the library') }}">
        <button class="btn btn-sm">{{ __('Search') }}</button>
    </form>
</div>

<div class="kinds">
    <a href="{{ route('portal.library', request()->except(['kind', 'page'])) }}" class="{{ !$kind ? 'on' : '' }}"><span class="ic">@icon('folder')</span><b>{{ __('All') }}</b><em>{{ $kindCounts->sum() }}</em></a>
    @foreach(\App\Support\Portal::KINDS as $k => [$label, $icon])
        <a href="{{ route('portal.library', ['kind' => $k] + request()->except(['kind', 'page'])) }}" class="{{ $kind === $k ? 'on' : '' }}"><span class="ic">@icon($icon)</span><b>{{ __($label) }}</b><em>{{ $kindCounts[$k] ?? 0 }}</em></a>
    @endforeach
</div>

<div class="chips" style="margin-bottom:24px">
    <a href="{{ route('portal.library', request()->except(['topic', 'page'])) }}" class="chip {{ !$topic ? 'on' : '' }}"><span class="ic">@icon('folder')</span>{{ __('Every topic') }}</a>
    @foreach($topics as $t)
        <a href="{{ route('portal.library', ['topic' => $t->slug] + request()->except(['topic', 'page'])) }}" class="chip {{ $topic?->id === $t->id ? 'on' : '' }}" style="--c: {{ $t->color }}"><span class="ic">@icon($t->icon)</span>{{ $t->tr('name') }}</a>
    @endforeach
</div>

@if($items->count())
    <div class="rgrid">@foreach($items as $r) @include('portal.partials.rcard') @endforeach</div>
    {{ $items->links() }}
@else
    <div class="empty">@icon('folder'){{ request('q') ? __('Nothing matches your search.') : __('Nothing here yet.') }}</div>
@endif
@endsection
