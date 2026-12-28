@extends('layouts.admin')
@section('title', 'Change Password')
@section('content')
<form class="box" method="post" style="max-width:480px">
    @csrf @method('PUT')
    <div class="field"><label>Current password</label><input type="password" name="current_password" required>@error('current_password')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label>New password</label><input type="password" name="password" required minlength="8">@error('password')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label>Confirm new password</label><input type="password" name="password_confirmation" required></div>
    <button class="btn btn-red">Update password</button>
</form>
@endsection
