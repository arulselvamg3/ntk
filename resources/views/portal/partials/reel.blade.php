{{-- A cadre's reel or post in the Feed. params: $t (ForumThread with link_url) --}}
@php($thumb = $t->link_thumb ?? $t->image_url ?? $t->resource?->thumb_url)
@php($plat = $t->platform)
<article class="reelc">
    <a class="rthumb" href="{{ $t->link_url }}" target="_blank" rel="noopener nofollow" aria-label="{{ __('Open and watch') }}: {{ $t->title }}">
        @if($thumb)<img src="{{ $thumb }}" alt="" loading="lazy">@else<span class="art">@icon($plat[1] ?? 'film')</span>@endif
        <span class="playbtn">@icon('play')</span>
        @if($plat)<span class="kind">@icon($plat[1]) {{ $plat[0] }}</span>@endif
    </a>
    <div class="rbody">
        @include('portal.partials.who', ['m' => $t, 'small' => true])
        <p class="cap">{{ $t->title }}</p>
        @if($t->resource)<a class="from" href="{{ route('portal.library.show', $t->resource) }}">@icon('folder') {{ __('Made from') }}: {{ $t->resource->tr('title') }}</a>@endif
        <div class="racts">
            <a class="mini-btn go" href="{{ $t->link_url }}" target="_blank" rel="noopener nofollow">@icon('external') {{ __('Watch & share') }}</a>
            <a class="mini-btn" href="{{ route('portal.forum.thread', $t) }}">@icon('chat') {{ $t->reply_count }}</a>
        </div>
    </div>
</article>
