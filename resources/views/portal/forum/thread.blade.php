@extends('layouts.portal')
@section('title', $thread->title)
@section('heading', $thread->title)

@section('portal')
@php($mod = $cadre->isModerator())
<a class="crumb dark" href="{{ route('portal.forum.board', $thread->board) }}">@icon('back') {{ $thread->board->tr('name') }}</a>

@if($thread->is_hidden)<div class="alert bad">@icon('eyeoff') {{ __('This discussion is hidden by a moderator.') }}</div>@endif
@if($thread->is_locked)<div class="alert warn">@icon('lock') {{ __('This discussion is closed for new replies.') }}</div>@endif

<article class="post main">
    <header>@include('portal.partials.author', ['c' => $thread->cadre, 'at' => $thread->created_at])</header>
    @if($thread->link_url)
        <a class="linkcard" href="{{ $thread->link_url }}" target="_blank" rel="noopener nofollow">
            @if($thread->link_thumb)<img src="{{ $thread->link_thumb }}" alt="" loading="lazy">@endif
            <span><span class="plat">@icon($thread->platform[1]) {{ $thread->platform[0] }}</span><b class="break">{{ $thread->link_url }}</b><small>{{ __('Open and watch') }} @icon('external')</small></span>
        </a>
    @endif
    <div class="pbody">{!! nl2br(e($thread->body)) !!}</div>
    @if($thread->resource)
        <p class="made">@icon('folder') {{ __('Made from') }} <a href="{{ route('portal.library.show', $thread->resource) }}">{{ $thread->resource->tr('title') }}</a></p>
    @endif
    @include('portal.forum.actions', ['type' => 'thread', 'm' => $thread, 'liked' => in_array('t'.$thread->id, $liked)])
    @if($mod)
        <div class="modbar">
            <b>@icon('shield') {{ __('Moderator') }}</b>
            @foreach([['pin', 'unpin', 'is_pinned', 'pinned', 'Pin', 'Unpin'], ['lock', 'unlock', 'is_locked', 'lock', 'Close replies', 'Open replies'], ['hide', 'unhide', 'is_hidden', 'eyeoff', 'Hide', 'Show']] as [$on, $off, $f, $ic, $l1, $l2])
                <form method="post" action="{{ route('portal.forum.moderate', $thread) }}">@csrf<input type="hidden" name="action" value="{{ $thread->{$f} ? $off : $on }}"><button class="mini-btn">@icon($ic) {{ __($thread->{$f} ? $l2 : $l1) }}</button></form>
            @endforeach
        </div>
    @endif
</article>

<h2 class="h-sec">@icon('chat') {{ trans_choice(':count reply|:count replies', $replies->count(), ['count' => $replies->count()]) }}</h2>
<div class="replies">
    @foreach($replies as $r)
        <article class="post {{ $r->is_hidden ? 'hidden' : '' }}" id="r{{ $r->id }}">
            <header>@include('portal.partials.author', ['c' => $r->cadre, 'at' => $r->created_at])@if($r->is_hidden)<span class="tag">@icon('eyeoff') {{ __('Hidden') }}</span>@endif</header>
            <div class="pbody">{!! nl2br(e($r->body)) !!}</div>
            @include('portal.forum.actions', ['type' => 'reply', 'm' => $r, 'liked' => in_array('r'.$r->id, $liked)])
            @if($mod)<form class="modbar" method="post" action="{{ route('portal.forum.reply.hide', $r) }}">@csrf<button class="mini-btn">@icon('eyeoff') {{ __($r->is_hidden ? 'Show' : 'Hide') }}</button></form>@endif
        </article>
    @endforeach
    <span id="replies-end"></span>
</div>

@if(!$thread->is_locked || $mod)
    <form class="form reply-form" method="post" action="{{ route('portal.forum.reply', $thread) }}">
        @csrf
        <div class="field"><label for="body">{{ __('Your reply') }}</label>
            <textarea id="body" name="body" rows="4" required minlength="2" maxlength="3000" placeholder="{{ __('Say what works well, then one thing to improve.') }}">{{ old('body') }}</textarea></div>
        <button class="btn">@icon('chat') {{ __('Reply') }}</button>
    </form>
@endif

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
    // Support (like) without reloading the page
    document.querySelectorAll('form[data-like]').forEach(f => f.addEventListener('submit', async e => {
        e.preventDefault();
        const btn = f.querySelector('button');
        try {
            const res = await fetch(f.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(f) });
            if (!res.ok) throw 0;
            const d = await res.json();
            btn.classList.toggle('on', d.liked); btn.setAttribute('aria-pressed', d.liked); btn.querySelector('em').textContent = d.count;
        } catch { f.submit(); }
    }));
    // Flag dialog
    const box = document.getElementById('flagbox'), form = box.querySelector('[data-flag-form]');
    document.querySelectorAll('[data-flag]').forEach(b => b.addEventListener('click', () => { form.action = b.dataset.flag; box.showModal(); }));
    box.querySelector('[data-flag-close]').addEventListener('click', () => box.close());
    // Confirm removal
    document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
})();
</script>
@endpush
@endsection
