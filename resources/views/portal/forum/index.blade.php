@extends('layouts.portal')
@section('title', $board ? $board->tr('name') : __('Forum'))
@section('heading', $board ? $board->tr('name') : __('Discussion forum'))
@section('sub', $board ? $board->tr('description') : __('Share the reels and shorts you published, ask for feedback and help each other. Be kind, stick to facts.'))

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

<div class="pgrid forum">
    <div>
        @if($threads->count())
            <div class="feed">@foreach($threads as $t) @include('portal.partials.fcard') @endforeach</div>
            {{ $threads->links() }}
        @else
            <div class="empty">@icon('chat'){{ request('q') ? __('Nothing matches your search.') : __('No discussions yet. Be the first to share!') }}
                <a class="btn btn-sm" href="{{ route('portal.forum.create', $board ? ['board' => $board->slug] : []) }}">@icon('upload') {{ __('Start a discussion') }}</a></div>
        @endif
    </div>
    <aside class="fside">
        @if($updates->count())
            <div class="panel">
                <h3>@icon('mic') {{ __('Official updates') }}</h3>
                <div class="mini">@foreach($updates as $u)<a href="{{ route('portal.forum.thread', $u) }}"><span class="ic" style="--c:var(--red)">@icon('mic')</span><span>{{ $u->title }}<small class="muted" style="display:block">{{ $u->created_at->diffForHumans() }}</small></span></a>@endforeach</div>
                <a class="more" href="{{ route('portal.updates') }}">{{ __('See all') }} @icon('arrow')</a>
            </div>
        @endif
        @if($top->where('posts_count', '>', 0)->count())
            <div class="panel">
                <h3>@icon('people') {{ __('Most active cadres') }}</h3>
                <ol class="toplist">@foreach($top->where('posts_count', '>', 0) as $c)<li><span class="avatar sm">{{ $c->initial }}</span><b>{{ $c->name }}</b><em>{{ trans_choice(':count post|:count posts', $c->posts_count, ['count' => $c->posts_count]) }}</em></li>@endforeach</ol>
                <a class="more" href="{{ route('portal.cadres') }}">{{ __('See all') }} @icon('arrow')</a>
            </div>
        @endif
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
