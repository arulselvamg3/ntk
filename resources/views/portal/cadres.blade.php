@extends('layouts.portal')
@section('title', __('Cadres'))
@section('heading', __('Fellow cadres'))
@section('sub', __('Most active in the forum first. Follow each other’s pages, share each other’s work and grow together.'))

@section('portal')
<div class="filterbar">
    <div class="row">
        <nav class="seg">
            <a href="{{ route('portal.cadres', request()->except(['social', 'page'])) }}" class="{{ !request('social') ? 'on' : '' }}">{{ __('Everyone') }}</a>
            <a href="{{ route('portal.cadres', ['social' => 1] + request()->except(['social', 'page'])) }}" class="{{ request('social') ? 'on' : '' }}">{{ __('With social media pages') }}</a>
        </nav>
    </div>
</div>
@include('portal.partials.filters', ['fields' => ['district'], 'placeholder' => __('Search by name'), 'keep' => ['social']])
@if($items->count())
    <p class="muted small">{{ trans_choice(':count cadre|:count cadres', $items->total(), ['count' => $items->total()]) }}</p>
    <div class="cgrid">@foreach($items as $c) @include('portal.partials.cadre-card', ['rank' => $items->firstItem() + $loop->index]) @endforeach</div>
    {{ $items->links() }}
@else
    <div class="empty">@icon('people'){{ __('Nothing here yet.') }}</div>
@endif
<p class="muted small" style="margin-top:24px">@icon('user') {{ __('Add or change your own links in') }} <a class="link" href="{{ route('portal.profile') }}">{{ __('Profile') }}</a>.</p>
@endsection
