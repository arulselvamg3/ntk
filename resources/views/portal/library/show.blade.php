@extends('layouts.portal')
@section('title', $item->tr('title'))
@section('heading', $item->tr('title'))

@section('portal')
<a class="crumb dark" href="{{ route('portal.library') }}">@icon('back') {{ __('Back to the library') }}</a>
<div class="detail">
    <div>
        @if($item->youtube_embed)
            <div class="player embed"><iframe src="{{ $item->youtube_embed }}" title="{{ $item->tr('title') }}" allow="accelerometer; encrypted-media; picture-in-picture; fullscreen" loading="lazy"></iframe></div>
        @elseif($item->thumb_url)
            <img class="rhero" src="{{ $item->thumb_url }}" alt="">
        @endif

        <div class="row-btns" style="margin:18px 0 28px">
            @if($item->file_path)
                <a class="btn btn-green" href="{{ route('portal.library.download', $item) }}">@icon('download') {{ __('Download') }} @if($item->size_label)<small>({{ $item->size_label }})</small>@endif</a>
            @elseif($item->external_url)
                <a class="btn btn-green" href="{{ route('portal.library.download', $item) }}" target="_blank" rel="noopener">@icon('external') {{ __('Open / download') }}</a>
            @endif
            @if($item->file_path && $item->external_url)
                <a class="btn btn-line" href="{{ $item->external_url }}" target="_blank" rel="noopener">@icon('external') {{ __('Open link') }}</a>
            @endif
            <a class="btn btn-gold" href="{{ route('portal.forum.create', ['board' => 'share-your-work', 'resource' => $item->id]) }}">@icon('upload') {{ __('I made something with this') }}</a>
        </div>

        @if($item->tr('description'))<div class="prose">{!! nl2br(e($item->tr('description'))) !!}</div>@endif

        @if($item->tr('usage_notes'))
            <h2 class="h-sec">@icon('info') {{ __('How to use it') }}</h2>
            <ul class="benefits">@foreach($item->trLines('usage_notes') as $line)<li><span class="tick">@icon('check')</span>{{ $line }}</li>@endforeach</ul>
        @endif

        @if($item->source_list)
            <h2 class="h-sec">@icon('shield') {{ __('Sources') }}</h2>
            @include('portal.partials.sources', ['sources' => $item->source_list])
        @endif
    </div>
    <aside class="aside">
        <div class="panel">
            <h3>@icon($item->kind_icon) {{ __($item->kind_label) }}</h3>
            <dl class="meta">
                @if($item->category)<dt>{{ __('Topic') }}</dt><dd>{{ $item->category->tr('name') }}</dd>@endif
                <dt>{{ __('Added') }}</dt><dd>{{ $item->created_at->format('d M Y') }}</dd>
                @if($item->file_name)<dt>{{ __('File') }}</dt><dd class="break">{{ $item->file_name }}</dd>@endif
                <dt>{{ __('Downloads') }}</dt><dd>{{ $item->download_count }}</dd>
            </dl>
        </div>
        @if($shared->count())
            <div class="panel">
                <h3>@icon('film') {{ __('Made with this') }}</h3>
                <div class="mini">@foreach($shared as $t)<a href="{{ route('portal.forum.thread', $t) }}"><span class="ic">@icon($t->platform[1] ?? 'chat')</span><span>{{ $t->title }}<small class="muted" style="display:block">{{ $t->cadre?->name }}</small></span></a>@endforeach</div>
            </div>
        @endif
        @if($related->count())
            <div class="panel">
                <h3>@icon('folder') {{ __('More on this topic') }}</h3>
                <div class="mini">@foreach($related as $r)<a href="{{ route('portal.library.show', $r) }}"><span class="ic" style="--c:#0f8b8d">@icon($r->kind_icon)</span><span>{{ $r->tr('title') }}</span></a>@endforeach</div>
            </div>
        @endif
    </aside>
</div>
@endsection
