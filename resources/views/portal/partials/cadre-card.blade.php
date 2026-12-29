{{-- A fellow cadre: name and social media links only. params: $c --}}
@php($icons = ['youtube' => ['youtube', 'YouTube'], 'instagram' => ['instagram', 'Instagram'], 'facebook' => ['facebook', 'Facebook'], 'x' => ['twitter', 'X']])
<div class="ccard">
    <span class="avatar">{{ $c->initial }}</span>
    <span class="cname"><b>{{ $c->name }}</b>@if($c->id === auth('cadre')->id()) <small class="muted">({{ __('you') }})</small>@endif</span>
    <span class="csoc">
        @forelse($c->socialLinks() as $k => $url)
            <a href="{{ $url }}" target="_blank" rel="noopener nofollow" title="{{ $icons[$k][1] ?? $k }}" aria-label="{{ $c->name }} – {{ $icons[$k][1] ?? $k }}" class="s-{{ $k }}">@icon($icons[$k][0] ?? 'external')</a>
        @empty
            <small class="muted">{{ __('No links yet') }}</small>
        @endforelse
    </span>
</div>
