@extends('layouts.site')
@section('title', __('IT Wing sign in'))
@section('body_class', 'portal')

@section('content')
<section class="phead slim" style="--c:#0f8b8d">
    <div class="container rise">
        <h1>{{ __('IT Wing portal') }}</h1>
        <p class="sub">{{ __('Verified videos, images and facts for cadres who create content. Share your work and grow together.') }}</p>
    </div>
</section>
<section class="section psec">
    <div class="container auth">
        <form class="form" method="post" action="{{ route('portal.login.store') }}">
            @csrf
            <h2>{{ __('Sign in') }}</h2>
            @if(session('status'))<div class="alert">@icon('check') {{ session('status') }}</div>@endif
            @if($errors->any())<div class="alert bad">@icon('info') {{ $errors->first() }}</div>@endif
            <div class="field">
                <label for="login">{{ __('Mobile number or email') }}</label>
                <input id="login" name="login" value="{{ old('login') }}" required autocomplete="username" inputmode="email">
            </div>
            <div class="field">
                <label for="password">{{ __('Password') }}</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <label class="checkline"><input type="checkbox" name="remember" value="1"> {{ __('Keep me signed in on this phone') }}</label>
            <button class="btn" style="width:100%">@icon('key') {{ __('Sign in') }}</button>
            @if(\App\Support\Mailer::enabled('password_reset'))
                <p class="muted small"><a class="link" href="{{ route('portal.password.request') }}">{{ __('Forgot your password?') }}</a></p>
            @else
                <p class="muted small">{{ __('Forgot your password? Ask your district IT Wing coordinator to reset it.') }}</p>
            @endif
            <p class="auth-switch">{{ __('New here?') }} <a href="{{ route('portal.register') }}">{{ __('Create an account') }} @icon('arrow')</a></p>
        </form>
        <div class="auth-side">
            <h3>{{ __('New here?') }}</h3>
            <p>{{ __('Register once. The IT Wing checks your details and opens the portal for you.') }}</p>
            <ul class="benefits">
                <li><span class="tick">@icon('folder')</span>{{ __('Download verified videos and images') }}</li>
                <li><span class="tick">@icon('shield')</span>{{ __('Facts with sources for every claim') }}</li>
                <li><span class="tick">@icon('chat')</span>{{ __('Share your reels and get feedback') }}</li>
            </ul>
            <a class="btn btn-gold" href="{{ route('portal.register') }}">@icon('hand') {{ __('Register as a cadre') }}</a>
        </div>
    </div>
</section>
@endsection
