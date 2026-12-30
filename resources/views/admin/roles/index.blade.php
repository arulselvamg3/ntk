@extends('layouts.admin')
@section('title', 'Roles & Permissions')
@section('actions')@allowed('roles.create')<a class="btn btn-red" href="{{ route('admin.roles.create') }}">+ New role</a>@endallowed @endsection
@section('content')
<div class="box">
    <p style="margin-top:0;color:var(--muted)">A role is a set of permissions. Give each person the smallest role that lets them do their job.
        <b>Super admins</b> always have full access and are managed under Users.</p>
    <form class="filters" style="margin-bottom:14px"><input type="search" name="q" value="{{ request('q') }}" placeholder="Search roles…"><button class="btn btn-light">Search</button>@if(request('q'))<a class="btn btn-light" href="{{ url()->current() }}">Clear</a>@endif</form>
    <table>
        <tr><th>Role</th><th>Can access</th><th>Permissions</th><th>Users</th><th></th></tr>
        @forelse($items as $r)
            <tr>
                <td><b>{{ $r->name }}</b>@if($r->description)<br><small style="color:var(--muted)">{{ $r->description }}</small>@endif</td>
                <td>{{ $r->summary }}</td>
                <td>{{ count($r->permissions ?? []) }} / {{ count(\App\Support\Access::all()) }}</td>
                <td>@allowed('users.view')<a href="{{ route('admin.users.index', ['role' => $r->id]) }}">{{ $r->users_count }}</a>@else{{ $r->users_count }}@endallowed</td>
                <td class="actions">
                    @if(auth()->user()->isSuperAdmin() || auth()->user()->role_id !== $r->id)
                        @allowed('roles.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.roles.edit', $r) }}">Edit</a>@endallowed
                        @allowed('roles.delete')@include('admin.partials.delete', ['action' => route('admin.roles.destroy', $r), 'confirm' => 'Delete the role '.$r->name.'?'])@endallowed
                    @else
                        <small style="color:var(--muted)">Your role</small>
                    @endif
                </td>
            </tr>
        @empty <tr><td colspan="5" class="empty">No roles yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
