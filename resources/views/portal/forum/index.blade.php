@extends('layouts.portal')
@section('title', $board ? $board->tr('name') : __('Forum'))
@section('heading', $board ? $board->tr('name') : __('Discussion forum'))
@section('sub', $board ? $board->tr('description') : __('Share the reels and shorts you published, ask for feedback and help each other. Be kind, stick to facts.'))

@section('portal')
<div class="pgrid forum">
    <div>
        <div class="head-row">
            <nav class="seg">
                <a href="{{ route('portal.forum') }}" class="{{ !$board && !request('mine') ? 'on' : '' }}">{{ __('Everything') }}</a>
                <a href="{{ route('portal.forum', ['mine' => 1]) }}" class="{{ request('mine') ? 'on' : '' }}">{{ __('Mine') }}</a>
            </nav>
            <a class="btn btn-sm" href="{{ route('portal.forum.create', $board ? ['board' => $board->slug] : []) }}">@icon('upload') {{ __('New post') }}</a>
        </div>
        @if($threads->count())
            <div class="tlist">@foreach($threads as $t) @include('portal.partials.trow') @endforeach</div>
            {{ $threads->links() }}
        @else
            <div class="empty">@icon('chat'){{ __('No discussions yet. Be the first to share!') }}</div>
        @endif
    </div>
    <aside>
        <div class="boards">
            @foreach($boards as $b)
                <a href="{{ route('portal.forum.board', $b) }}" class="{{ $board?->id === $b->id ? 'on' : '' }}">
                    <span class="ic">@icon($b->icon)</span>
                    <span><b>{{ $b->tr('name') }}</b><small>{{ $b->tr('description') }}</small></span>
                    <em>{{ $b->threads_count }}</em>
                </a>
            @endforeach
        </div>
        <div class="panel rules">
            <h3>@icon('shield') {{ __('Forum rules') }}</h3>
            <ul>
                <li>{{ __('Share facts with sources. If unsure, ask first.') }}</li>
                <li>{{ __('Give feedback on the work, never on the person.') }}</li>
                <li>{{ __('No personal attacks, abuse or private details of anyone.') }}</li>
                <li>{{ __('Use the flag button to tell moderators about a problem.') }}</li>
            </ul>
        </div>
    </aside>
</div>
@endsection
