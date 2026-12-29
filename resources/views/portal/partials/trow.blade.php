{{-- Forum thread row. params: $t --}}
<a class="trow {{ $t->is_hidden ? 'hidden' : '' }}" href="{{ route('portal.forum.thread', $t) }}">
    <span class="avatar">{{ $t->cadre?->initial ?? '?' }}</span>
    <span class="tmain">
        <b>@if($t->is_pinned)<span class="tag pin">@icon('pinned')</span>@endif @if($t->is_locked)<span class="tag">@icon('lock')</span>@endif @if($t->is_hidden)<span class="tag">@icon('eyeoff')</span>@endif {{ $t->title }}</b>
        <small>{{ $t->cadre?->name ?? __('Former member') }} · {{ $t->board?->tr('name') }} · {{ ($t->last_activity_at ?? $t->created_at)->diffForHumans() }}
            @if($t->platform) · <span class="plat">@icon($t->platform[1]) {{ $t->platform[0] }}</span>@endif</small>
    </span>
    <span class="tcount" title="{{ __('Replies') }}">@icon('chat') {{ $t->reply_count }}</span>
    <span class="tcount" title="{{ __('Support') }}">@icon('thumb') {{ $t->like_count }}</span>
</a>
