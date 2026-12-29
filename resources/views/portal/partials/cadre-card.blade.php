{{-- A fellow cadre: name, forum post count and social media links only. params: $c, $rank (optional) --}}
@php($icons = ['youtube' => ['youtube', 'YouTube'], 'instagram' => ['instagram', 'Instagram'], 'facebook' => ['facebook', 'Facebook'], 'x' => ['twitter', 'X']])
<div class="ccard {{ $c->id === auth('cadre')->id() ? 'me' : '' }}">
    <span class="avatar">{{ $c->initial }}@if(!empty($rank) && $rank <= 3 && ($c->posts_count ?? 0) > 0)<i class="medal m{{ $rank }}">{{ $rank }}</i>@endif</span>
    <span class="cname"><b>{{ $c->name }}</b>@if($c->id === auth('cadre')->id()) <small class="muted">({{ __('you') }})</small>@endif
        <small class="posts">@icon('chat') {{ trans_choice(':count post|:count posts', $c->posts_count ?? 0, ['count' => $c->posts_count ?? 0]) }}</small></span>
    <span class="csoc">
        @forelse($c->socialLinks() as $k => $url)
            <a href="{{ $url }}" target="_blank" rel="noopener nofollow" title="{{ $icons[$k][1] ?? $k }}" aria-label="{{ $c->name }} – {{ $icons[$k][1] ?? $k }}" class="s-{{ $k }}">@icon($icons[$k][0] ?? 'external')</a>
        @empty
            <small class="muted">{{ __('No links yet') }}</small>
        @endforelse
    </span>
</div>
