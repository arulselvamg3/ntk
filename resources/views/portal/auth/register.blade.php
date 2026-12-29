@extends('layouts.site')
@section('title', __('Register as a cadre'))
@section('body_class', 'portal')

@section('content')
<section class="phead slim" style="--c:#0f8b8d">
    <div class="container rise">
        <h1>{{ __('Register as a cadre') }}</h1>
        <p class="sub">{{ __('Fill this once. After the IT Wing verifies you, the portal opens with your mobile number and password.') }}</p>
    </div>
</section>
<section class="section psec">
    <div class="narrow">
        <form class="form" method="post" action="{{ route('portal.register.store') }}">
            @csrf
            @if($errors->any())<div class="alert bad">@icon('info') {{ $errors->first() }}</div>@endif

            <h3 class="fstep"><span>1</span>{{ __('About you') }}</h3>
            <div class="form-row">
                <div class="field"><label for="name">{{ __('Your name') }} *</label>
                    <input id="name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name">
                    @error('name')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="phone">{{ __('Mobile number') }} *</label>
                    <input id="phone" name="phone" type="tel" inputmode="numeric" value="{{ old('phone') }}" required maxlength="20" autocomplete="tel">
                    @error('phone')<div class="error">{{ $message }}</div>@enderror</div>
            </div>
            <div class="form-row">
                <div class="field"><label for="district">{{ __('District') }} *</label>
                    <select id="district" name="district" required>
                        <option value="">{{ __('Choose') }}</option>
                        @foreach(\App\Support\Portal::districts() as $d)<option value="{{ $d }}" @selected(old('district') === $d)>{{ __($d) }}</option>@endforeach
                    </select>
                    @error('district')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="constituency">{{ __('Assembly constituency') }}</label>
                    <input id="constituency" name="constituency" value="{{ old('constituency') }}" maxlength="120"></div>
            </div>
            <div class="form-row">
                <div class="field"><label for="email">{{ __('Email') }} <span class="muted">({{ __('optional') }})</span></label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email">
                    @error('email')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="member_id">{{ __('Party membership number') }} <span class="muted">({{ __('optional') }})</span></label>
                    <input id="member_id" name="member_id" value="{{ old('member_id') }}" maxlength="60"></div>
            </div>
            <div class="field"><label for="about">{{ __('What can you do?') }} <span class="muted">({{ __('editing, design, voice-over, writing…') }})</span></label>
                <textarea id="about" name="about" rows="3" maxlength="500">{{ old('about') }}</textarea></div>

            <h3 class="fstep"><span>2</span>{{ __('Your social media pages') }} <span class="muted">({{ __('optional') }})</span></h3>
            <div class="form-row">
                @foreach(['youtube' => 'YouTube', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'x' => 'X (Twitter)'] as $k => $label)
                    <div class="field"><label for="s-{{ $k }}">{{ $label }}</label>
                        <input id="s-{{ $k }}" name="socials[{{ $k }}]" type="url" value="{{ old('socials.'.$k) }}" placeholder="https://">
                        @error('socials.'.$k)<div class="error">{{ $message }}</div>@enderror</div>
                @endforeach
            </div>

            <h3 class="fstep"><span>3</span>{{ __('Password') }}</h3>
            <div class="form-row">
                <div class="field"><label for="password">{{ __('Password') }} * <span class="muted">({{ __('at least 8 letters') }})</span></label>
                    <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
                    @error('password')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="password_confirmation">{{ __('Type the password again') }} *</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"></div>
            </div>

            <label class="pledge"><input type="checkbox" name="pledge" value="1" required @checked(old('pledge'))>
                <span><b>{{ __('My pledge') }}</b>{{ __('I will share only verified facts with sources, respect everyone in discussions, and use party resources only for the party’s work.') }}</span></label>
            @error('pledge')<div class="error">{{ $message }}</div>@enderror

            <button class="btn btn-green" style="width:100%;margin-top:18px">@icon('hand') {{ __('Send my registration') }}</button>
            <p class="muted small" style="text-align:center">{{ __('Already registered?') }} <a class="link" href="{{ route('portal.login') }}">{{ __('Sign in') }}</a></p>
        </form>
    </div>
</section>
@endsection
