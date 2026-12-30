@extends('layouts.portal')
@section('title', $board ? $board->tr('name') : __('Discuss'))
@section('heading', $board ? $board->tr('name') : __('Discuss'))
@section('sub', $board ? $board->tr('description') : __('Share what you posted, get feedback, help each other.'))

@section('portal')
<div class="fbar">
    <div class="chips" role="navigation" aria-label="{{ __('Boards') }}">
        <a href="{{ route('portal.forum') }}" class="chip {{ !$board && !request('mine') ? 'on' : '' }}"><span class="ic">@icon('chat')</span>{{ __('Everything') }}</a>
        @foreach($boards as $b)
            <a href="{{ route('portal.forum.board', $b) }}" class="chip {{ $board?->id === $b->id ? 'on' : '' }}" style="--c:#0f8b8d"><span class="ic">@icon($b->icon)</span>{{ $b->tr('name') }} <em>{{ $b->threads_count }}</em></a>
        @endforeach
        <a href="{{ route('portal.forum', ['mine' => 1]) }}" class="chip {{ request('mine') ? 'on' : '' }}"><span class="ic">@icon('user')</span>{{ __('Mine') }}</a>
    </div>
    <div class="row">
        <form class="search" role="search">
            @icon('search')
            @if(request('mine'))<input type="hidden" name="mine" value="1">@endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search discussions') }}" aria-label="{{ __('Search discussions') }}">
            <button class="btn btn-sm">{{ __('Search') }}</button>
        </form>
        <a class="btn" href="{{ route('portal.forum.create', $board ? ['board' => $board->slug] : []) }}">@icon('upload') {{ __('Start a discussion') }}</a>
    </div>
</div>

<div class="forum-full">
    <div>
        @if($threads->count())
            <div class="feed">@foreach($threads as $t) @include('portal.partials.fcard') @endforeach</div>
            {{ $threads->links() }}
        @else
            <div class="empty">@icon('chat'){{ request('q') ? __('Nothing matches your search.') : __('No discussions yet. Be the first to share!') }}
                <a class="btn btn-sm" href="{{ route('portal.forum.create', $board ? ['board' => $board->slug] : []) }}">@icon('upload') {{ __('Start a discussion') }}</a></div>
        @endif
    </div>
</div>
@endsection
