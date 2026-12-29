@extends('layouts.site')
@section('title', $article->tr('title'))
@section('description', \Illuminate\Support\Str::limit($article->tr('summary') ?? '', 155))

@section('content')
@php($color = $article->type === 'factcheck' ? $article->verdict_color : ($article->category?->color ?? '#0f8b8d'))
<section class="phead" style="--c: {{ $color }}">
    <div class="container rise">
        <a class="crumb" href="{{ route('knowledge.index') }}">@icon('back') {{ __('Facts & policy') }}</a>
        <div><span class="badge"><span class="ic">@icon($article->type_icon)</span>{{ __($article->type_label) }}</span></div>
        <h1>{{ $article->tr('title') }}</h1>
        <p class="sub">@if($article->category){{ $article->category->tr('name') }} · @endif{{ __('Checked') }} {{ ($article->reviewed_on ?? $article->updated_at)->format('d M Y') }}</p>
    </div>
</section>
<div class="actbar">
    <div class="container">
        <button class="abtn listen" data-listen="kb-text" data-stop="{{ __('Stop') }}" data-unsupported="{{ __('Sorry, your phone cannot read aloud.') }}"><span class="ic">@icon('listen')</span><span class="lbl">{{ __('Listen') }}</span></button>
        <a class="abtn share" href="https://wa.me/?text={{ urlencode($article->tr('title').' — '.url()->current()) }}" target="_blank" rel="noopener"><span class="ic">@icon('whatsapp')</span>{{ __('Share on WhatsApp') }}</a>
    </div>
</div>
<section class="section" style="padding-top:48px">
    <div class="container detail">
        <div id="kb-text">
            @if($article->type === 'factcheck')
                <div class="claim" style="--v: {{ $article->verdict_color }}">
                    <small>{{ __('The claim') }}</small>
                    <b>“{{ $article->tr('claim') ?: $article->tr('title') }}”</b>
                    <span class="verdict big" style="--v: {{ $article->verdict_color }}">{{ __('Verdict') }}: {{ __($article->verdict_label) }}</span>
                </div>
            @endif
            @if($article->tr('summary'))<p class="lede">{{ $article->tr('summary') }}</p>@endif

            @if($article->trLines('key_facts'))
                <h2 class="h-sec">@icon('check') {{ __('Key facts') }}</h2>
                <ul class="benefits">@foreach($article->trLines('key_facts') as $f)<li><span class="tick">@icon('check')</span>{{ $f }}</li>@endforeach</ul>
            @endif

            @if($article->tr('body'))<div class="prose" style="margin-top:32px">{!! $article->tr('body') !!}</div>@endif

            @if($article->source_list)
                <h2 class="h-sec">@icon('read') {{ __('Sources — check them yourself') }}</h2>
                @include('portal.partials.sources', ['sources' => $article->source_list])
            @endif
        </div>
        <aside class="aside">
            <div class="panel">
                <h3>@icon('shield') {{ __('Think. Question. Verify.') }}</h3>
                <p class="muted">{{ __('Every point here has a source. Open the sources, compare, and decide for yourself.') }}</p>
                @if(auth('cadre')->user()?->isVerified())
                    <a class="btn btn-sm" href="{{ route('portal.forum.create', ['board' => 'share-your-work']) }}">@icon('upload') {{ __('I made content on this') }}</a>
                @endif
            </div>
            @if($related->count())
                <div class="panel">
                    <h3>@icon('read') {{ __('Read next') }}</h3>
                    <div class="mini">@foreach($related as $r)<a href="{{ route('knowledge.show', $r) }}" style="--c: {{ $r->type === 'factcheck' ? $r->verdict_color : '#0f8b8d' }}"><span class="ic">@icon($r->type_icon)</span><span>{{ $r->tr('title') }}</span></a>@endforeach</div>
                </div>
            @endif
        </aside>
    </div>
</section>
@endsection
