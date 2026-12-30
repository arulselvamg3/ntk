@extends('layouts.site')
@section('title', __('IT Wing portal'))
@section('body_class', 'portal')

@section('content')
@php($tone = ['pending' => ['clock', '#e08e00'], 'rejected' => ['close', '#e3241b'], 'suspended' => ['lock', '#6b7280']][$cadre->status] ?? ['info', '#6b7280'])
<section class="phead slim" style="--c:{{ $tone[1] }}">
    <div class="container rise">
        <h1>{{ __('Hello, :name', ['name' => $cadre->name]) }}</h1>
        <p class="sub">{{ __('IT Wing portal') }}</p>
    </div>
</section>
<section class="section psec">
    <div class="narrow">
        <div class="status-card" style="--c:{{ $tone[1] }}">
            <span class="big">@icon($tone[0])</span>
            <h2>{{ __($cadre->status_label) }}</h2>
            @if($cadre->status === 'pending')
                <p>@if($cadre->phone){{ __('Thank you for registering. The IT Wing will check your details and open the portal for you. This usually takes a day or two. Someone may call you on :phone.', ['phone' => $cadre->phone]) }}@else{{ __('Thank you for registering. The IT Wing will check your details and open the portal for you. This usually takes a day or two. We will email you at :email.', ['email' => $cadre->email]) }}@endif</p>
            @elseif($cadre->status === 'rejected')
                <p>{{ __('We could not approve your registration.') }}</p>
            @else
                <p>{{ __('Your portal access is paused. Please contact your district IT Wing coordinator.') }}</p>
            @endif
            @if($cadre->status_note)<blockquote>{{ $cadre->status_note }}</blockquote>@endif
            <div class="row-btns">
                <a class="btn btn-line" href="{{ route('knowledge.index') }}">@icon('shield') {{ __('Read facts & policy') }}</a>
                <form method="post" action="{{ route('portal.logout') }}">@csrf<button class="btn btn-line">@icon('logout') {{ __('Sign out') }}</button></form>
            </div>
        </div>
    </div>
</section>
@endsection
