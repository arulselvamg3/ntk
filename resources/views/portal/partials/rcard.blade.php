{{-- Resource card. params: $r --}}
<a class="rcard" href="{{ route('portal.library.show', $r) }}" style="--c: {{ $r->category?->color ?? '#0f8b8d' }}">
    <span class="rmedia">
        @if($r->thumb_url)<img src="{{ $r->thumb_url }}" alt="" loading="lazy">@else<span class="art">@icon($r->kind_icon)</span>@endif
        @if($r->kind === 'video')<span class="playbtn">@icon('play')</span>@endif
        <span class="kind">@icon($r->kind_icon) {{ __($r->kind_label) }}</span>
        @if($r->min_level !== 'member')<span class="only">@icon('lock') {{ __('Creators') }}</span>@endif
    </span>
    <span class="rbody">
        <b>{{ $r->tr('title') }}</b>
        <small>@icon('calendar') {{ ($r->clip_date ?? $r->created_at)->translatedFormat('j M Y') }}@if($r->category) · {{ $r->category->tr('name') }}@endif</small>
    </span>
</a>
