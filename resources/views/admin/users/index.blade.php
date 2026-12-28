@extends('layouts.admin')
@section('title', 'Users')
@section('actions')@allowed('users.create')<a class="btn btn-red" href="{{ route('admin.users.create') }}">+ Add user</a>@endallowed @endsection
@section('content')
<div class="box">
    <form class="filters" style="margin-bottom:14px">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name or email…">
        <select name="role">
            <option value="">All roles</option>
            <option value="super" @selected(request('role') === 'super')>Super admin</option>
            @foreach($roles as $r)<option value="{{ $r->id }}" @selected(request('role') == $r->id)>{{ $r->name }}</option>@endforeach
        </select>
        <button class="btn btn-light">Filter</button>
    </form>
    <table>
        <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last sign-in</th><th></th></tr>
        @forelse($items as $u)
            <tr>
                <td><b>{{ $u->name }}</b>@if($u->is(auth()->user())) <small style="color:var(--muted)">(you)</small>@endif</td>
                <td>{{ $u->email }}</td>
                <td><span class="role-tag {{ $u->is_admin ? 'super' : ($u->role ? '' : 'none') }}">{{ $u->role_label }}</span></td>
                <td>{!! $u->is_active ? '<span class="pill on">Active</span>' : '<span class="pill off">Disabled</span>' !!}</td>
                <td>{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                <td class="actions">
                    @if(! $u->is_admin || auth()->user()->isSuperAdmin())
                        @allowed('users.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.users.edit', $u) }}">Edit</a>@endallowed
                        @allowed('users.delete')
                            @unless($u->is(auth()->user()))
                                @include('admin.partials.delete', ['action' => route('admin.users.destroy', $u), 'confirm' => 'Delete '.$u->name.'? They will no longer be able to sign in.'])
                            @endunless
                        @endallowed
                    @endif
                </td>
            </tr>
        @empty <tr><td colspan="6" class="empty">No users found.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
