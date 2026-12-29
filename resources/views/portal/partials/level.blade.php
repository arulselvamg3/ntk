@if($c && $c->level !== 'member')<span class="lvl {{ $c->level }}">@icon($c->level === 'moderator' ? 'shield' : 'film'){{ __($c->level_label) }}</span>@endif
