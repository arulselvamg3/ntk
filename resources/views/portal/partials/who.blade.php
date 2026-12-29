{{-- Author line for a thread or comment. params: $m (ForumThread|ForumReply), $small (bool) --}}
@if($m instanceof \App\Models\ForumThread && $m->user_id)
    <span class="who-line">
        <span class="avatar {{ !empty($small) ? 'sm' : '' }} official"><img src="{{ site_image('logo', 'ntk-emblem.png') }}" alt=""></span>
        <span><b>{{ __('NTK IT Wing') }}</b> <span class="lvl official">@icon('check'){{ __('Official') }}</span><small>{{ $m->created_at->diffForHumans() }}</small></span>
    </span>
@else
    <span class="who-line">
        <span class="avatar {{ !empty($small) ? 'sm' : '' }}">{{ $m->cadre?->initial ?? '?' }}</span>
        <span><b>{{ $m->cadre?->name ?? __('Former member') }}</b> @include('portal.partials.level', ['c' => $m->cadre])<small>{{ $m->created_at->diffForHumans() }}</small></span>
    </span>
@endif
