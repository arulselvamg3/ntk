@extends('layouts.portal')
@section('title', $thread->title)
@section('heading', $thread->title)

@section('portal')
@php($mod = $cadre->isModerator())
@php($official = $thread->isOfficial())
<a class="crumb dark" href="{{ $official ? route('portal.updates') : route('portal.forum.board', $thread->board) }}">@icon('back') {{ $official ? __('Official updates') : $thread->board->tr('name') }}</a>

@if($thread->is_hidden)<div class="alert bad">@icon('eyeoff') {{ __('This discussion is hidden by a moderator.') }}</div>@endif

<div class="tlayout">
<div>
<article class="post main {{ $official ? 'official' : '' }}">
    <header class="fmeta">@include('portal.partials.who', ['m' => $thread])
        @if($thread->board)<span class="bchip">@icon($thread->board->icon) {{ $thread->board->tr('name') }}</span>@endif</header>
    @if($thread->image_url)<img class="post-img" src="{{ $thread->image_url }}" alt="">@endif
    @if($thread->link_url)
        <a class="linkcard" href="{{ $thread->link_url }}" target="_blank" rel="noopener nofollow">
            @if($thread->link_thumb)<img src="{{ $thread->link_thumb }}" alt="" loading="lazy">@endif
            <span><span class="plat">@icon($thread->platform[1]) {{ $thread->platform[0] }}</span><b class="break">{{ $thread->link_url }}</b><small>{{ __('Open and watch') }} @icon('external')</small></span>
        </a>
    @endif
    <div class="pbody">{!! nl2br(e($thread->body)) !!}</div>
    @if($thread->resource && $thread->resource->visibleTo($cadre))
        <p class="made">@icon('folder') {{ __('Made from') }} <a href="{{ route('portal.library.show', $thread->resource) }}">{{ $thread->resource->tr('title') }}</a></p>
    @endif
    <div class="pacts">
        <a class="mini-btn" href="#reply-form">@icon('chat') {{ __('Comment') }}</a>
        @if(!$official && $thread->cadre_id !== $cadre->id)
            <button class="mini-btn" type="button" data-flag="{{ route('portal.forum.flag', ['thread', $thread->id]) }}">@icon('flag') {{ __('Report') }}</button>
        @endif
        @if(!$official && ($thread->cadre_id === $cadre->id || $mod))
            <form method="post" action="{{ route('portal.forum.destroy', ['thread', $thread->id]) }}" data-confirm="{{ __('Remove this discussion and all its comments?') }}">@csrf @method('DELETE')
                <button class="mini-btn danger">@icon('close') {{ __('Remove') }}</button></form>
        @endif
    </div>
    @if($mod && !$official)
        <div class="modbar">
            <b>@icon('shield') {{ __('Moderator') }}</b>
            @foreach([['pin', 'unpin', 'is_pinned', 'pinned', 'Pin', 'Unpin'], ['lock', 'unlock', 'is_locked', 'lock', 'Close replies', 'Open replies'], ['hide', 'unhide', 'is_hidden', 'eyeoff', 'Hide', 'Show']] as [$on, $off, $f, $ic, $l1, $l2])
                <form method="post" action="{{ route('portal.forum.moderate', $thread) }}">@csrf<input type="hidden" name="action" value="{{ $thread->{$f} ? $off : $on }}"><button class="mini-btn">@icon($ic) {{ __($thread->{$f} ? $l2 : $l1) }}</button></form>
            @endforeach
        </div>
    @endif
</article>

<section class="comments" aria-labelledby="ctitle">
    <h2 class="h-sec" id="ctitle">@icon('chat') {{ trans_choice(':count comment|:count comments', $count, ['count' => $count]) }}</h2>

    @if(!$thread->is_locked || $mod)
        <form class="cform" id="reply-form" method="post" action="{{ route('portal.forum.reply', $thread) }}">
            @csrf
            <input type="hidden" name="parent_id" value="{{ old('parent_id', $replyTo?->id) }}">
            <div class="replying" @if(!old('parent_id', $replyTo?->id)) hidden @endif>
                @icon('chat') {{ __('Replying to') }} <b data-replying-name>{{ $replyTo?->cadre?->name }}</b>
                <a href="{{ route('portal.forum.thread', $thread) }}#reply-form" class="link" data-reply-cancel>{{ __('Cancel') }}</a>
            </div>
            <span class="avatar sm">{{ $cadre->initial }}</span>
            <div class="cfield">
                <label class="sr-only" for="body">{{ __('Your comment') }}</label>
                <textarea id="body" name="body" rows="2" required minlength="2" maxlength="3000" placeholder="{{ __('Write a comment… Say what works well, then one thing to improve.') }}">{{ old('body') }}</textarea>
                @error('body')<div class="error">{{ $message }}</div>@enderror
                <button class="btn btn-sm">@icon('chat') {{ __('Post comment') }}</button>
            </div>
        </form>
    @else
        <div class="alert warn">@icon('lock') {{ __('This discussion is closed for new replies.') }}</div>
    @endif

    <div class="ctree">
        @forelse($tree->get(0, collect()) as $r)
            @include('portal.forum.comment', ['r' => $r, 'depth' => 1])
        @empty
            <p class="muted nocmt">{{ __('No comments yet. Start the conversation!') }}</p>
        @endforelse
    </div>
</section>
</div>
</div>

<dialog class="flagbox" id="flagbox">
    <form method="post" data-flag-form>
        @csrf
        <h3>@icon('flag') {{ __('Tell a moderator') }}</h3>
        <div class="field"><label for="reason">{{ __('What is wrong?') }}</label>
            <textarea id="reason" name="reason" rows="3" required minlength="3" maxlength="300"></textarea></div>
        <div class="row-btns"><button class="btn btn-sm">{{ __('Send') }}</button><button class="btn btn-sm btn-line" type="button" data-flag-close>{{ __('Cancel') }}</button></div>
    </form>
</dialog>
@push('scripts')
<script>
(() => {
    // Reply to a comment: move the comment box under it (falls back to ?reply=ID without JavaScript)
    const form = document.getElementById('reply-form');
    if (form) {
        const home = form.parentNode, anchor = form.nextSibling;
        const parent = form.querySelector('[name=parent_id]'), bar = form.querySelector('.replying'), who = form.querySelector('[data-replying-name]');
        const text = form.querySelector('textarea');
        const reset = () => { parent.value = ''; bar.hidden = true; home.insertBefore(form, anchor); };
        document.querySelectorAll('[data-reply]').forEach(a => a.addEventListener('click', e => {
            e.preventDefault();
            parent.value = a.dataset.reply; who.textContent = a.dataset.name || ''; bar.hidden = false;
            document.querySelector('[data-slot="' + a.dataset.reply + '"]').appendChild(form);
            text.focus();
        }));
        form.querySelector('[data-reply-cancel]').addEventListener('click', e => { e.preventDefault(); reset(); });
        if (parent.value) { const slot = document.querySelector('[data-slot="' + parent.value + '"]'); if (slot) { slot.appendChild(form); } }
    }
    // Report dialog
    const box = document.getElementById('flagbox'), flagForm = box.querySelector('[data-flag-form]');
    document.querySelectorAll('[data-flag]').forEach(b => b.addEventListener('click', () => { flagForm.action = b.dataset.flag; box.showModal(); }));
    box.querySelector('[data-flag-close]').addEventListener('click', () => box.close());
    document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
})();
</script>
@endpush
@endsection
