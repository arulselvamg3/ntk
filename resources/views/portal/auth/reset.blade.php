@extends('layouts.site')
@section('title', __('Choose a new password'))
@section('body_class', 'portal')

@section('content')
<section class="phead slim" style="--c:#0f8b8d">
    <div class="container rise"><h1>{{ __('Choose a new password') }}</h1></div>
</section>
<section class="section psec">
    <div class="container auth one">
        <form class="form" method="post" action="{{ route('portal.password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            @if($errors->any())<div class="alert bad">@icon('info') {{ $errors->first() }}</div>@endif
            <div class="field">
                <label for="email">{{ __('Email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email">
            </div>
            <div class="field">
                <label for="password">{{ __('New password') }}</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
            </div>
            <div class="field">
                <label for="password_confirmation">{{ __('Type it again') }}</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
            </div>
            <button class="btn" style="width:100%">@icon('key') {{ __('Save new password') }}</button>
        </form>
    </div>
</section>
@endsection
