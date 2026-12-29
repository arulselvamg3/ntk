@extends('layouts.portal')
@section('title', __('Cadres'))
@section('heading', __('Fellow cadres'))
@section('sub', __('Most active in the forum first. Follow each other’s pages, share each other’s work and grow together.'))

@section('portal')
<div class="filterbar">
    <div class="row">
        <nav class="seg">
            <a href="{{ route('portal.cadres', request()->only('q')) }}" class="{{ !request('social') ? 'on' : '' }}">{{ __('Everyone') }}</a>
            <a href="{{ route('portal.cadres', ['social' => 1] + request()->only('q')) }}" class="{{ request('social') ? 'on' : '' }}">{{ __('With social media pages') }}</a>
        </nav>
        <form class="search" role="search">
            @icon('search')
            @if(request('social'))<input type="hidden" name="social" value="1">@endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search by name') }}" aria-label="{{ __('Search by name') }}">
            <button class="btn btn-sm">{{ __('Search') }}</button>
        </form>
    </div>
</div>
@if($items->count())
    <p class="muted small">{{ trans_choice(':count cadre|:count cadres', $items->total(), ['count' => $items->total()]) }}</p>
    <div class="cgrid">@foreach($items as $c) @include('portal.partials.cadre-card', ['rank' => $items->firstItem() + $loop->index]) @endforeach</div>
    {{ $items->links() }}
@else
    <div class="empty">@icon('people'){{ __('Nothing here yet.') }}</div>
@endif
<p class="muted small" style="margin-top:24px">@icon('user') {{ __('Add or change your own links in') }} <a class="link" href="{{ route('portal.profile') }}">{{ __('Profile') }}</a>.</p>
@endsection
