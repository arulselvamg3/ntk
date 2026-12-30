@extends('layouts.portal')
@section('title', __('Party news'))
@section('heading', __('Party news'))
@section('sub', __('News from the NTK IT Wing. Read, then comment.'))

@section('portal')
@if($announcements->count())
    <div class="notices" style="margin-bottom:28px">
        @foreach($announcements as $a)
            <article class="notice {{ $a->is_pinned ? 'pinned' : '' }}">
                <div class="nhead"><b>@if($a->is_pinned)@icon('pinned') @endif{{ $a->tr('title') }}</b><small>{{ $a->created_at->format('d M Y') }}</small></div>
                @if($a->tr('body'))<p>{!! nl2br(e($a->tr('body'))) !!}</p>@endif
                <div class="row-btns">
                    @if($a->resource && $a->resource->visibleTo($cadre))<a class="btn btn-sm" href="{{ route('portal.library.show', $a->resource) }}">@icon('folder') {{ __('Open the resource') }}</a>@endif
                    @if($a->link_url)<a class="btn btn-sm btn-line" href="{{ $a->link_url }}" target="_blank" rel="noopener">@icon('external') {{ __('Open link') }}</a>@endif
                </div>
            </article>
        @endforeach
    </div>
@endif
@include('portal.partials.filters', ['fields' => ['from'], 'placeholder' => __('Search party news')])
@if($items->count())
    <div class="timeline">
        @foreach($items->groupBy(fn ($u) => $u->is_pinned ? 'pinned' : $u->created_at->toDateString()) as $key => $group)
            <h2 class="tday">
                @if($key === 'pinned')@icon('pinned') {{ __('Pinned') }}
                @else
                    @php($d = \Carbon\Carbon::parse($key))
                    @icon('calendar') {{ $d->isToday() ? __('Today') : ($d->isYesterday() ? __('Yesterday') : $d->translatedFormat('j F Y, l')) }}
                @endif
            </h2>
            @foreach($group as $u)
                <article class="ucard">
                    <header class="fmeta">@include('portal.partials.who', ['m' => $u])</header>
                    <h3><a href="{{ route('portal.forum.thread', $u) }}">{{ $u->title }}</a></h3>
                    @if($u->image_url)<a href="{{ route('portal.forum.thread', $u) }}"><img class="post-img" src="{{ $u->image_url }}" alt="" loading="lazy"></a>@endif
                    <div class="pbody clamp">{!! nl2br(e(\Illuminate\Support\Str::limit($u->body, 700))) !!}</div>
                    <div class="row-btns" style="margin-top:14px">
                        @if($u->resource && $u->resource->visibleTo($cadre))<a class="btn btn-sm btn-line" href="{{ route('portal.library.show', $u->resource) }}">@icon('folder') {{ __('Open the resource') }}</a>@endif
                        @if($u->link_url)<a class="btn btn-sm btn-line" href="{{ $u->link_url }}" target="_blank" rel="noopener">@icon('external') {{ __('Open link') }}</a>@endif
                        <a class="btn btn-sm" href="{{ route('portal.forum.thread', $u) }}#reply-form">@icon('chat') {{ $u->reply_count ? trans_choice(':count comment|:count comments', $u->reply_count, ['count' => $u->reply_count]) : __('Comment') }}</a>
                    </div>
                </article>
            @endforeach
        @endforeach
    </div>
    {{ $items->links() }}
@else
    <div class="empty">@icon('mic'){{ __('No updates yet. The IT Wing posts here every day.') }}</div>
@endif
@endsection
