@extends('layouts.site')
@section('title', $page->tr('title'))
@section('description', $page->meta_description ?? $page->tr('title'))

@section('content')
<section class="phead">
    @if($page->banner)<div class="bgimg" style="background-image:url('{{ asset('storage/'.$page->banner) }}')"></div>@endif
    <div class="container rise">
        <h1>{{ $page->tr('title') }}</h1>
        @if($page->meta_description)<p class="sub">{{ $page->meta_description }}</p>@endif
    </div>
</section>
<section class="section">
    <div class="narrow">
        <div style="display:flex;gap:10px;margin-bottom:28px">
            <button class="abtn listen" data-listen="page-text" data-stop="{{ __('Stop') }}" data-unsupported="{{ __('Sorry, your phone cannot read aloud.') }}"><span class="ic">@icon('listen')</span><span class="lbl">{{ __('Listen') }}</span></button>
        </div>
        <div class="prose" id="page-text" data-reveal>{!! $page->tr('content') !!}</div>
    </div>
</section>
@endsection
