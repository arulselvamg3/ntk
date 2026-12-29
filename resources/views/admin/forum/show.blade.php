@extends('layouts.admin')
@section('title', $thread->title)
@section('actions')<a class="btn btn-light" href="{{ route('admin.forum.index') }}">← Forum</a> <a class="btn btn-light" href="{{ route('portal.forum.thread', $thread) }}" target="_blank">View in portal</a>@endsection
@section('content')
<div class="form-grid">
    <div>
        <div class="box post-box">
            <div class="post-head"><b>{{ $thread->cadre?->name ?? ($thread->user ? $thread->user->name.' (official)' : 'Former member') }}</b> <small>· {{ $thread->board->name }} · {{ $thread->created_at->format('d M Y, H:i') }}</small></div>
            @if($thread->image_url)<img class="preview" src="{{ $thread->image_url }}" alt="">@endif
            @if($thread->link_url)<p><a href="{{ $thread->link_url }}" target="_blank" rel="noopener nofollow">{{ $thread->link_url }} ↗</a></p>@endif
            <div>{!! nl2br(e($thread->body)) !!}</div>
            @if($thread->resource)<p class="hint">Made from: {{ $thread->resource->title }}</p>@endif
            @foreach($thread->flags as $f)<div class="flag-note">⚑ {{ $f->cadre?->name ?? 'Someone' }}: {{ $f->reason }}</div>@endforeach
        </div>
        <h2 style="margin:22px 0 12px;font-size:1.05rem">{{ $replies->count() }} replies</h2>
        @foreach($replies as $r)
            <div class="box post-box {{ $r->is_hidden ? 'is-hidden' : '' }}" id="r{{ $r->id }}">
                <div class="post-head"><b>{{ $r->cadre?->name ?? 'Former member' }}</b> <small>· {{ $r->created_at->format('d M Y, H:i') }}@if($r->parent) · replying to {{ $r->parent->cadre?->name ?? 'a comment' }}@endif</small> @if($r->is_hidden)<span class="pill off">Hidden</span>@endif @if($r->removed_at)<span class="pill">Removed by author</span>@endif</div>
                <div>{!! nl2br(e($r->body)) !!}</div>
                @foreach($r->flags as $f)<div class="flag-note">⚑ {{ $f->cadre?->name ?? 'Someone' }}: {{ $f->reason }}</div>@endforeach
                <div class="actions" style="justify-content:flex-start;margin-top:10px">
                    @allowed('forum.edit')<form method="post" action="{{ route('admin.forum.moderateReply', $r) }}">@csrf @method('PUT')<button class="btn btn-light btn-sm">{{ $r->is_hidden ? 'Show' : 'Hide' }}</button></form>@endallowed
                    @allowed('forum.delete')@include('admin.partials.delete', ['action' => route('admin.forum.destroyReply', $r), 'confirm' => 'Delete this reply?'])@endallowed
                </div>
            </div>
        @endforeach
    </div>
    <div class="box">
        <h2>Moderate</h2>
        @allowed('forum.edit')
            @foreach(['is_pinned' => ['Pin to the top', 'Unpin'], 'is_locked' => ['Close for replies', 'Open for replies'], 'is_hidden' => ['Hide from cadres', 'Show to cadres']] as $field => [$on, $off])
                <form method="post" action="{{ route('admin.forum.moderate', $thread) }}" style="margin-bottom:8px">@csrf @method('PUT')
                    <input type="hidden" name="field" value="{{ $field }}"><button class="btn btn-light" style="width:100%">{{ $thread->{$field} ? $off : $on }}</button></form>
            @endforeach
        @endallowed
        @allowed('forum.delete')
            <form method="post" action="{{ route('admin.forum.destroy', $thread) }}" data-confirm="Delete this whole discussion and its replies?" style="margin-top:16px">@csrf @method('DELETE')
                <button class="btn btn-danger" style="width:100%">Delete discussion</button></form>
        @endallowed
        @if($thread->cadre)
            @allowed('cadres.view')<p class="hint" style="margin-top:16px">Author: <a href="{{ route('admin.cadres.index', ['q' => $thread->cadre->phone]) }}">{{ $thread->cadre->name }} ({{ $thread->cadre->phone }})</a></p>@endallowed
        @endif
    </div>
</div>
@endsection
