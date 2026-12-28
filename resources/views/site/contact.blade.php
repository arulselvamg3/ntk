@extends('layouts.site')
@section('title', __('Contact us'))

@section('content')
<section class="phead">
    <div class="container rise">
        <h1>{{ __('Talk to us') }}</h1>
        <p class="sub">{{ __('Tell us about a problem in your area, or ask about any scheme. The fastest way is a call or WhatsApp.') }}</p>
    </div>
</section>
<section class="section">
    <div class="container grid two" style="align-items:start">
        <div class="quick" data-reveal>
            @if(!empty($site['whatsapp']))<a class="wa" href="https://wa.me/{{ preg_replace('/\D/', '', $site['whatsapp']) }}" target="_blank" rel="noopener"><span class="ic">@icon('whatsapp')</span><span><b>WhatsApp</b><small>{{ $site['whatsapp'] }}</small></span></a>@endif
            @if(!empty($site['phone']))<a href="tel:{{ $site['phone'] }}"><span class="ic">@icon('phone')</span><span><b>{{ __('Call us') }}</b><small>{{ $site['phone'] }}</small></span></a>@endif
            @if(!empty($site['email']))<a href="mailto:{{ $site['email'] }}"><span class="ic">@icon('mail')</span><span><b>{{ __('Email') }}</b><small>{{ $site['email'] }}</small></span></a>@endif
            @if(!empty($site['address']))<a href="https://maps.google.com/?q={{ urlencode($site['address']) }}" target="_blank" rel="noopener"><span class="ic">@icon('pin')</span><span><b>{{ __('Office') }}</b><small>{{ $site['address'] }}</small></span></a>@endif
            @include('partials.socials')
        </div>
        <form class="form" method="post" action="{{ route('messages.store') }}" data-reveal>
            @csrf
            <input type="hidden" name="type" value="contact">
            @include('site.form-fields', ['withMessage' => true])
            <button class="btn" style="width:100%">@icon('arrow') {{ __('Send message') }}</button>
        </form>
    </div>
</section>
@endsection
