{{-- One comment and the answers under it. params: $r (ForumReply), $tree (parent id => replies), $thread, $depth --}}
@php
    $kids = $tree->get($r->id, collect());
    $mine = $r->cadre_id === $cadre->id;
    $mod = $cadre->isModerator();
    $hiddenForMe = $r->is_hidden && !$mod && !$mine;
@endphp
@if(!($hiddenForMe && $kids->isEmpty()))
<div class="cmt {{ $depth >= 4 ? 'flat' : '' }}" id="c{{ $r->id }}">
    <div class="cbox {{ $r->is_hidden ? 'is-hidden' : '' }}">
        @if($r->removed_at)
            <p class="gone">@icon('close') {{ __('This comment was removed by its author.') }}</p>
        @elseif($hiddenForMe)
            <p class="gone">@icon('eyeoff') {{ __('Hidden by a moderator.') }}</p>
        @else
            <header>@include('portal.partials.who', ['m' => $r, 'small' => true])@if($r->is_hidden)<span class="tag wide">@icon('eyeoff') {{ __('Hidden') }}</span>@endif</header>
            <div class="ctext">{!! nl2br(e($r->body)) !!}</div>
            <div class="cacts">
                @if(!$thread->is_locked || $mod)
                    <a class="mini-btn" href="{{ route('portal.forum.thread', ['thread' => $thread, 'reply' => $r->id]) }}#reply-form" data-reply="{{ $r->id }}" data-name="{{ $r->cadre?->name }}">@icon('chat') {{ __('Reply') }}</a>
                @endif
                @if(!$mine)<button class="mini-btn" type="button" data-flag="{{ route('portal.forum.flag', ['reply', $r->id]) }}">@icon('flag') {{ __('Report') }}</button>@endif
                @if($mine || $mod)
                    <form method="post" action="{{ route('portal.forum.destroy', ['reply', $r->id]) }}" data-confirm="{{ __('Remove this comment?') }}">@csrf @method('DELETE')<button class="mini-btn danger">@icon('close') {{ __('Remove') }}</button></form>
                @endif
                @if($mod)
                    <form method="post" action="{{ route('portal.forum.reply.hide', $r) }}">@csrf<button class="mini-btn">@icon('eyeoff') {{ __($r->is_hidden ? 'Show' : 'Hide') }}</button></form>
                @endif
            </div>
        @endif
        <div class="reply-slot" data-slot="{{ $r->id }}"></div>
    </div>
    @if($kids->count())
        <div class="ckids">
            @foreach($kids as $child) @include('portal.forum.comment', ['r' => $child, 'depth' => $depth + 1]) @endforeach
        </div>
    @endif
</div>
@endif
