@extends('layouts.portal')
@section('title', __('Profile'))
@section('heading', __('My profile'))

@section('portal')
<div class="pgrid">
    <form class="form" method="post" action="{{ route('portal.profile.update') }}">
        @csrf @method('PUT')
        <h2>{{ __('My details') }}</h2>
        <div class="field"><label for="name">{{ __('Your name') }} *</label><input id="name" name="name" value="{{ old('name', $me->name) }}" required maxlength="120"></div>
        <div class="field"><label>{{ __('Mobile number') }}</label><input value="{{ $me->phone }}" disabled><small class="muted">{{ __('To change your number, ask the IT Wing.') }}</small></div>
        <div class="form-row">
            <div class="field"><label for="district">{{ __('District') }} *</label>
                <select id="district" name="district" required>@foreach(\App\Support\Portal::districts() as $d)<option value="{{ $d }}" @selected(old('district', $me->district) === $d)>{{ __($d) }}</option>@endforeach</select></div>
            <div class="field"><label for="constituency">{{ __('Assembly constituency') }}</label><input id="constituency" name="constituency" value="{{ old('constituency', $me->constituency) }}" maxlength="120"></div>
        </div>
        <div class="field"><label for="email">{{ __('Email') }} *</label><input id="email" name="email" type="email" value="{{ old('email', $me->email) }}" required>@error('email')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label for="about">{{ __('What can you do?') }}</label><textarea id="about" name="about" rows="3" maxlength="500">{{ old('about', $me->about) }}</textarea></div>
        <div class="form-row">
            @foreach(['youtube' => 'YouTube', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'x' => 'X (Twitter)'] as $k => $label)
                <div class="field"><label for="s-{{ $k }}">{{ $label }}</label><input id="s-{{ $k }}" name="socials[{{ $k }}]" type="url" value="{{ old('socials.'.$k, $me->socials[$k] ?? '') }}" placeholder="https://">
                    @error('socials.'.$k)<div class="error">{{ $message }}</div>@enderror</div>
            @endforeach
        </div>
        <button class="btn">@icon('check') {{ __('Save') }}</button>
    </form>
    <div>
        <div class="panel">
            <h3>@icon('shield') {{ __('My access') }}</h3>
            <dl class="meta">
                <dt>{{ __('Status') }}</dt><dd>{{ __($me->status_label) }}</dd>
                <dt>{{ __('Role') }}</dt><dd>{{ __($me->level_label) }}</dd>
                @if($me->verified_at)<dt>{{ __('Verified on') }}</dt><dd>{{ $me->verified_at->format('d M Y') }}</dd>@endif
            </dl>
        </div>
        <form class="form" method="post" action="{{ route('portal.profile.password') }}" style="margin-top:24px">
            @csrf @method('PUT')
            <h2>{{ __('Change password') }}</h2>
            <div class="field"><label for="current_password">{{ __('Current password') }}</label><input id="current_password" name="current_password" type="password" required autocomplete="current-password">@error('current_password')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field"><label for="password">{{ __('New password') }}</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">@error('password')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field"><label for="password_confirmation">{{ __('Type the password again') }}</label><input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"></div>
            <button class="btn btn-line">@icon('key') {{ __('Change password') }}</button>
        </form>
    </div>
</div>
@endsection
