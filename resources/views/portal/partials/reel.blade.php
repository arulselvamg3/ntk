{{-- A cadre's reel or post in the Feed, as a picture tile. Tap = open it on Instagram/YouTube…; the bubble = its comments. params: $t (ForumThread with link_url) --}}
@php($thumb = $t->reel_thumb)
@php($plat = $t->platform)
<article class="rtile">
    @if($t->resource)
        {{-- The IT Wing video this reel was made from --}}
        <a class="rt-ref" href="{{ route('portal.library.show', $t->resource) }}" title="{{ __('Made from') }}: {{ $t->resource->tr('title') }}">
            <span class="ic">@icon($t->resource->kind_icon)</span>
            <span><small>{{ __('Source video') }} · {{ $t->resource->day->translatedFormat('j M') }}</small><b>{{ $t->resource->tr('title') }}</b></span>
        </a>
    @endif
    <div class="rt-media">
    <a class="rt-open" href="{{ $t->link_url }}" target="_blank" rel="noopener nofollow" title="{{ $t->title }}">
        @if($thumb)<img src="{{ $thumb }}" alt="" loading="lazy" onerror="this.remove()" @class(['yt' => str_contains($thumb, 'i.ytimg.com')])>@endif
        <span class="art">@icon($plat[1] ?? 'film')</span>
        @if($plat)<span class="kind kind-{{ $plat[1] }}">@icon($plat[1]) <span>{{ $plat[0] }}</span></span>@endif
        <span class="rt-play">@icon('play')</span>
        <span class="rt-foot">
            <span class="rt-who"><span class="avatar sm">{{ $t->cadre?->initial ?? '?' }}</span><b>{{ $t->cadre?->name ?? __('Former member') }}</b></span>
            <span class="rt-cap">{{ $t->title }}</span>
            <small>{{ $t->created_at->diffForHumans() }}@if($t->cadre?->place) · {{ $t->cadre->place }}@endif</small>
        </span>
    </a>
    <a class="rt-chat" href="{{ route('portal.forum.thread', $t) }}" title="{{ __('Comments') }}" aria-label="{{ __('Comments') }}: {{ $t->reply_count }}">@icon('chat') {{ $t->reply_count }}</a>
    </div>
</article>
