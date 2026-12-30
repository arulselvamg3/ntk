{{-- Resource card. params: $r; optional $progress ([id => ['open'=>, 'share'=>, 'post'=>]]) --}}
@php($my = isset($progress) ? ($progress[$r->id] ?? []) : null)
<a class="rcard" href="{{ route('portal.library.show', $r) }}" style="--c: {{ $r->category?->color ?? '#0f8b8d' }}">
    <span class="rmedia">
        @if($r->thumb_url)<img src="{{ $r->thumb_url }}" alt="" loading="lazy">@else<span class="art">@icon($r->kind_icon)</span>@endif
        @if($r->kind === 'video')<span class="playbtn">@icon('play')</span>@endif
        <span class="kind">@icon($r->kind_icon) {{ __($r->kind_label) }}</span>
        @if($my !== null)
            @if(!empty($my['post']))<span class="only done">@icon('check') {{ __('Done') }}</span>
            @else<span class="only todo">{{ count($my) }}/3</span>@endif
        @elseif($r->min_level !== 'member')<span class="only">@icon('lock') {{ __('Creators') }}</span>@endif
    </span>
    <span class="rbody">
        <b>{{ $r->tr('title') }}</b>
        <small>@icon('calendar') {{ $r->day->translatedFormat('j M Y') }}@if($r->category) · {{ $r->category->tr('name') }}@endif</small>
        @isset($r->cadres_count)
            <span class="rstats"><span title="{{ __('Cadres who took part') }}">@icon('people') {{ $r->cadres_count }}</span><span title="{{ __('Posts made from it') }}">@icon('film') {{ $r->posts_count }}</span></span>
        @endisset
    </span>
</a>
