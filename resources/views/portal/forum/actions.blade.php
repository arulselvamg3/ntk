{{-- Support / flag / remove buttons under a post. params: $type (thread|reply), $m, $liked --}}
<div class="pacts">
    <form method="post" action="{{ route('portal.forum.like', [$type, $m->id]) }}" data-like>@csrf
        <button class="mini-btn {{ $liked ? 'on' : '' }}" aria-pressed="{{ $liked ? 'true' : 'false' }}">@icon('thumb') {{ __('Support') }} <em>{{ $m->like_count }}</em></button></form>
    @if($m->cadre_id !== $cadre->id)
        <button class="mini-btn" type="button" data-flag="{{ route('portal.forum.flag', [$type, $m->id]) }}">@icon('flag') {{ __('Report') }}</button>
    @endif
    @if($m->cadre_id === $cadre->id || $cadre->isModerator())
        <form method="post" action="{{ route('portal.forum.destroy', [$type, $m->id]) }}" data-confirm="{{ __('Remove this for good?') }}">@csrf @method('DELETE')
            <button class="mini-btn danger">@icon('close') {{ __('Remove') }}</button></form>
    @endif
</div>
