@extends('layouts.site')
@section('title', __('Join NTK'))

@section('content')
<section class="phead" style="--c:#18a04f">
    <div class="container rise">
        <h1>{{ __('Join the movement') }}</h1>
        <p class="sub">{{ __('Just your name and phone number. Our team will call you.') }}</p>
    </div>
</section>
<section class="section">
    <div class="container grid two" style="align-items:center">
        <div data-reveal>
            <div class="symbol" style="margin:0 auto 40px"><img src="{{ site_image('symbol', 'election-symbol.jpg') }}" alt="{{ __('Election symbol') }}"><span class="symbol-name">{{ site_text('symbol_name', __('Farmer')) }}</span></div>
            <ul class="benefits">
                <li><span class="tick">@icon('check')</span>{{ __('Take our schemes to your street and village') }}</li>
                <li><span class="tick">@icon('check')</span>{{ __('Share videos with your family and friends') }}</li>
                <li><span class="tick">@icon('check')</span>{{ __('Help people on voting day') }}</li>
            </ul>
        </div>
        <form class="form" method="post" action="{{ route('messages.store') }}" data-reveal>
            @csrf
            <input type="hidden" name="type" value="join">
            @include('site.form-fields', ['withMessage' => false])
            <div class="field">
                <label for="message">{{ __('How would you like to help?') }} <span class="muted">({{ __('optional') }})</span></label>
                <textarea id="message" name="message" rows="3">{{ old('message') }}</textarea>
            </div>
            <button class="btn btn-green" style="width:100%">@icon('hand') {{ __('Join now') }}</button>
        </form>
    </div>
</section>
@endsection
