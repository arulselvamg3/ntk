@extends('layouts.admin')
@section('title', 'Forum moderation')
@section('actions')@allowed('boards.view')<a class="btn btn-light" href="{{ route('admin.boards.index') }}">Boards</a>@endallowed @endsection
@section('content')
<div class="tabs">
    <a href="{{ route('admin.forum.index') }}" class="{{ $view === 'all' ? 'on' : '' }}">All discussions</a>
    <a href="{{ route('admin.forum.index', ['view' => 'flags']) }}" class="{{ $view === 'flags' ? 'on' : '' }} {{ $openFlags ? 'rejected' : '' }}">Flagged <em>{{ $openFlags }}</em></a>
    <a href="{{ route('admin.forum.index', ['view' => 'hidden']) }}" class="{{ $view === 'hidden' ? 'on' : '' }}">Hidden</a>
</div>

@if($view === 'flags')
    <div class="box">
        <table>
            <tr><th>Flagged post</th><th>Reason</th><th>Flagged by</th><th>When</th><th></th></tr>
            @forelse($flags as $f)
                @php($thread = $f->thread)
                <tr>
                    <td>@if($f->flaggable)<b>{{ $f->flaggable_type === \App\Models\ForumReply::class ? 'Reply in: ' : '' }}{{ $thread?->title }}</b><br><small>{{ \Illuminate\Support\Str::limit($f->flaggable->body, 120) }}</small>@else<i>Post removed</i>@endif</td>
                    <td>{{ $f->reason }}</td>
                    <td>{{ $f->cadre?->name ?? '—' }}</td>
                    <td><small>{{ $f->created_at->diffForHumans() }}</small></td>
                    <td class="actions">
                        @if($thread)<a class="btn btn-light btn-sm" href="{{ route('admin.forum.show', $thread) }}{{ $f->flaggable_type === \App\Models\ForumReply::class ? '#r'.$f->flaggable_id : '' }}">Open</a>@endif
                        @allowed('forum.edit')<form method="post" action="{{ route('admin.forum.resolve', $f) }}">@csrf @method('PUT')<button class="btn btn-light btn-sm">No action needed</button></form>@endallowed
                    </td>
                </tr>
            @empty <tr><td colspan="5" class="empty">No open flags. 🎉</td></tr>
            @endforelse
        </table>
        {{ $flags->links() }}
    </div>
@else
    <div class="box">
        <form class="filters" style="margin-bottom:14px">
            @if($view !== 'all')<input type="hidden" name="view" value="{{ $view }}">@endif
            <select name="board" onchange="this.form.submit()"><option value="">All boards</option>
                @foreach($boards as $b)<option value="{{ $b->id }}" @selected(request('board') == $b->id)>{{ $b->name }}</option>@endforeach</select>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search titles…"><button class="btn btn-light">Search</button>
        </form>
        <table>
            <tr><th>Discussion</th><th>Board</th><th>By</th><th>Replies</th><th>Support</th><th>State</th><th></th></tr>
            @forelse($threads as $t)
                <tr>
                    <td><b>{{ $t->title }}</b>@if($t->link_url)<br><small><a href="{{ $t->link_url }}" target="_blank" rel="noopener nofollow">{{ $t->platform[0] }} link ↗</a></small>@endif</td>
                    <td>{{ $t->board?->name }}</td>
                    <td>{{ $t->cadre?->name ?? '—' }}<br><small>{{ $t->created_at->format('d M Y') }}</small></td>
                    <td>{{ $t->reply_count }}</td>
                    <td>{{ $t->like_count }}</td>
                    <td>@if($t->is_pinned)<span class="pill gold">Pinned</span> @endif @if($t->is_locked)<span class="pill">Closed</span> @endif @if($t->is_hidden)<span class="pill off">Hidden</span> @endif @if($t->flags_count)<span class="pill off">⚑ {{ $t->flags_count }}</span>@endif</td>
                    <td class="actions"><a class="btn btn-light btn-sm" href="{{ route('admin.forum.show', $t) }}">Open</a></td>
                </tr>
            @empty <tr><td colspan="7" class="empty">No discussions.</td></tr>
            @endforelse
        </table>
        {{ $threads->links() }}
    </div>
@endif
@endsection
