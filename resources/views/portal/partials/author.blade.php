{{-- params: $c (cadre or null), $at (date) --}}
<span class="by">
    <span class="avatar sm">{{ $c?->initial ?? '?' }}</span>
    <span><b>{{ $c?->name ?? __('Former member') }}</b> @include('portal.partials.level', ['c' => $c])
        <small>@if($c?->district){{ $c->district }} · @endif{{ $at?->diffForHumans() }}</small></span>
</span>
