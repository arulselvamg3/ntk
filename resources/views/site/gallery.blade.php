@extends('layouts.site')
@section('title', __('Photos'))

@section('content')
<section class="phead">
    <div class="container rise">
        <h1>{{ $album ? $album->tr('title') : __('Photos') }}</h1>
        <p class="sub">{{ $album->description ?? __('Moments from meetings, campaigns and our work across Tamil Nadu.') }}</p>
    </div>
</section>
<section class="section" style="padding-top:44px">
    <div class="container">
        @if($albums->count())
            <div class="chips" style="margin-bottom:28px">
                <a href="{{ route('gallery') }}" class="chip {{ !$album ? 'on' : '' }}"><span class="ic">@icon('image')</span>{{ __('All photos') }}</a>
                @foreach($albums as $a)
                    <a href="{{ route('gallery', ['album' => $a->slug]) }}" class="chip {{ $album?->id === $a->id ? 'on' : '' }}"><span class="ic">@icon('calendar')</span>{{ $a->tr('title') }} ({{ $a->images_count }})</a>
                @endforeach
            </div>
        @endif
        @if($images->count())
            <div class="masonry" data-gallery>
                @foreach($images as $img)
                    <a href="{{ $img->url }}" data-lightbox data-caption="{{ $img->caption ?? $img->title }}" data-reveal="zoom" style="--d: {{ $loop->index % 4 }}">
                        <img src="{{ $img->url }}" alt="{{ $img->caption ?? $img->title }}" loading="lazy">
                        <figcaption>{{ $img->caption ?? $img->title }}</figcaption>
                    </a>
                @endforeach
            </div>
            {{ $images->links() }}
        @else
            <div class="empty">@icon('image'){{ __('Photos will appear here soon.') }}</div>
        @endif
    </div>
</section>
@endsection
