@extends('layouts.site')
@section('title', __('Forgot your password?'))
@section('body_class', 'portal')

@section('content')
<section class="phead slim" style="--c:#0f8b8d">
    <div class="container rise"><h1>{{ __('Forgot your password?') }}</h1>
        <p class="sub">{{ __('Type the email address you registered with. We will send you a link to choose a new password.') }}</p></div>
</section>
<section class="section psec">
    <div class="container auth one">
        <form class="form" method="post" action="{{ route('portal.password.email') }}">
            @csrf
            @if(session('status'))<div class="alert">@icon('check') {{ session('status') }}</div>@endif
            @if($errors->any())<div class="alert bad">@icon('info') {{ $errors->first() }}</div>@endif
            <div class="field">
                <label for="email">{{ __('Email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            </div>
            <button class="btn" style="width:100%">@icon('mail') {{ __('Send the reset link') }}</button>
            <p class="muted small">{{ __('No email on your account? Ask your district IT Wing coordinator to reset your password.') }}</p>
            <p class="auth-switch"><a href="{{ route('portal.login') }}">@icon('back') {{ __('Back to sign in') }}</a></p>
        </form>
    </div>
</section>
@endsection
