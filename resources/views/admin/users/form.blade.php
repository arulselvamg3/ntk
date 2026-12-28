@extends('layouts.admin')
@section('title', $item->exists ? 'Edit User' : 'New User')
@section('content')
@php($self = $item->exists && $item->is(auth()->user()))
<form class="box" method="post" action="{{ $item->exists ? route('admin.users.update', $item) : route('admin.users.store') }}" style="max-width:680px" autocomplete="off">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="row2">
        <div class="field"><label>Full name *</label><input type="text" name="name" value="{{ old('name', $item->name) }}" required>@error('name')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Email (used to sign in) *</label><input type="email" name="email" value="{{ old('email', $item->email) }}" required>@error('email')<div class="error">{{ $message }}</div>@enderror</div>
    </div>
    <div class="row2">
        <div class="field"><label>Password {{ $item->exists ? '' : '*' }}</label><input type="password" name="password" autocomplete="new-password" @required(! $item->exists)>
            <div class="hint">{{ $item->exists ? 'Leave blank to keep the current password.' : 'At least 8 characters.' }}</div>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Confirm password</label><input type="password" name="password_confirmation" autocomplete="new-password"></div>
    </div>

    <div class="field"><label>Role</label>
        @if($self)
            <div><span class="role-tag {{ $item->is_admin ? 'super' : '' }}">{{ $item->role_label }}</span></div>
            <div class="hint">You cannot change your own role or switch off your own account.</div>
        @else
            <select name="role_id">
                <option value="">— No role (cannot sign in unless super admin) —</option>
                @foreach($roles as $r)<option value="{{ $r->id }}" @selected(old('role_id', $item->role_id) == $r->id)>{{ $r->name }} — {{ $r->summary }}</option>@endforeach
            </select>
            <div class="hint">The role decides which CMS sections this person can see and change. @allowed('roles.view')<a href="{{ route('admin.roles.index') }}">Manage roles</a>@endallowed</div>
            @error('role_id')<div class="error">{{ $message }}</div>@enderror
        @endif
    </div>

    @unless($self)
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))> Account active (untick to block sign-in without deleting)</label>
        @if(auth()->user()->isSuperAdmin())
            <label class="check"><input type="checkbox" name="is_admin" value="1" @checked(old('is_admin', $item->is_admin))> Super admin — full access to everything, including users and roles</label>
            @error('is_admin')<div class="error">{{ $message }}</div>@enderror
        @endif
    @endunless

    <div style="margin-top:18px"><button class="btn btn-red">Save</button> <a class="btn btn-light" href="{{ route('admin.users.index') }}">Cancel</a></div>
</form>
@endsection
