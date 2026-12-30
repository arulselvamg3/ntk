{{-- Discussion card in the forum feed. params: $t (ForumThread) --}}
@php($thumb = $t->image_url ?? $t->link_thumb)
<article class="fcard {{ $t->is_pinned ? 'pinned' : '' }} {{ $t->is_hidden ? 'is-hidden' : '' }}">
    <a class="cover" href="{{ route('portal.forum.thread', $t) }}" aria-label="{{ $t->title }}"></a>
    <header class="fmeta">
        @include('portal.partials.who', ['m' => $t, 'small' => true])
        <span class="fflags">
            @if($t->is_pinned)<span class="tag pin" title="{{ __('Pinned') }}">@icon('pinned')</span>@endif
            @if($t->is_locked)<span class="tag" title="{{ __('Closed') }}">@icon('lock')</span>@endif
            @if($t->is_hidden)<span class="tag" title="{{ __('Hidden') }}">@icon('eyeoff')</span>@endif
            @if($t->board && !$t->isOfficial())<span class="bchip">@icon($t->board->icon) {{ $t->board->tr('name') }}</span>@endif
        </span>
    </header>
    <div class="fmain">
        <div class="ftext">
            <h3>{{ $t->title }}</h3>
            <p>{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $t->body), 170) }}</p>
        </div>
        @if($thumb)<span class="fthumb"><img src="{{ $thumb }}" alt="" loading="lazy">@if($t->link_thumb)<span class="playbtn">@icon('play')</span>@endif</span>@endif
    </div>
    <footer class="ffoot">
        <span>@icon('chat') {{ trans_choice(':count comment|:count comments', $t->reply_count, ['count' => $t->reply_count]) }}</span>
        @if($t->platform)<span class="plat">@icon($t->platform[1]) {{ $t->platform[0] }}</span>@endif
        <span class="when">@icon('clock') {{ __('Active') }} {{ ($t->last_activity_at ?? $t->created_at)->diffForHumans() }}</span>
    </footer>
</article>
