@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="stats">
    @foreach($counts as $label => [$n, $route])
        @allowed(\App\Support\Access::forRoute($route))<a class="stat" href="{{ route($route) }}"><b>{{ $n }}</b>{{ $label }}</a>@endallowed
    @endforeach
    @allowed('messages.view')<a class="stat" href="{{ route('admin.messages.index') }}" style="border-top-color:var(--gold)"><b>{{ $unread }}</b>Unread messages</a>@endallowed
</div>
<div class="box">
    <h2>Welcome, {{ auth()->user()->name }}</h2>
    <p style="margin:-6px 0 14px;color:var(--muted)">You are signed in as <b>{{ auth()->user()->role_label }}</b>.@if(auth()->user()->isSuperAdmin()) You have full access, including Users and Roles.@else You only see the sections your role allows.@endif</p>
    <h2>Quick actions</h2>
    <div class="filters">
        @allowed('schemes.create')<a class="btn btn-red" href="{{ route('admin.schemes.create') }}">+ New scheme</a>@endallowed
        @allowed('videos.create')<a class="btn btn-gold" href="{{ route('admin.videos.create', ['type' => 'explanation']) }}">+ Scheme explanation video</a>
        <a class="btn btn-gold" href="{{ route('admin.videos.create', ['type' => 'speech']) }}">+ Speech video</a>@endallowed
        @allowed('gallery.create')<a class="btn btn-light" href="{{ route('admin.gallery.index') }}">⬆ Upload photos</a>@endallowed
        @allowed('pages.create')<a class="btn btn-light" href="{{ route('admin.pages.create') }}">+ New CMS page</a>@endallowed
        @allowed('users.create')<a class="btn btn-light" href="{{ route('admin.users.create') }}">+ Add CMS user</a>@endallowed
        @allowed('cadres.edit')<a class="btn btn-light" href="{{ route('admin.cadres.index', ['status' => 'pending']) }}">✓ Verify cadres</a>@endallowed
        @allowed('resources.create')<a class="btn btn-light" href="{{ route('admin.resources.create') }}">+ Library resource</a>@endallowed
        @allowed('knowledge.create')<a class="btn btn-light" href="{{ route('admin.knowledge.create', ['type' => 'factcheck']) }}">+ Fact check</a>@endallowed
        @allowed('announcements.create')<a class="btn btn-light" href="{{ route('admin.announcements.create') }}">+ Announcement</a>@endallowed
    </div>
</div>
@allowed('messages.view')
<div class="box">
    <h2>Latest messages &amp; member requests</h2>
    @if($messages->count())
    <table>
        <tr><th>Type</th><th>Name</th><th>Phone</th><th>District</th><th>Received</th><th></th></tr>
        @foreach($messages as $m)
            <tr>
                <td><span class="pill {{ $m->type === 'join' ? 'gold' : '' }}">{{ $m->type === 'join' ? 'Join' : 'Contact' }}</span></td>
                <td>{!! $m->is_read ? e($m->name) : '<b>'.e($m->name).'</b>' !!}</td>
                <td>{{ $m->phone }}</td><td>{{ $m->district }}</td>
                <td>{{ $m->created_at->diffForHumans() }}</td>
                <td class="actions"><a class="btn btn-light btn-sm" href="{{ route('admin.messages.show', $m) }}">Open</a></td>
            </tr>
        @endforeach
    </table>
    @else<div class="empty">No messages yet.</div>@endif
</div>
@endallowed
@endsection
