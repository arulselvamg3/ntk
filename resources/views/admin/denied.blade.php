@extends('layouts.admin')
@section('title', 'No access')
@section('content')
<div class="box denied">
    <div class="big">🔒</div>
    <h2>You don't have permission for this</h2>
    <p style="color:var(--muted)">
        Your role ({{ auth()->user()->role_label }}) does not include
        @if($permission && $permission !== '*')
            <b>{{ \App\Support\Access::ACTIONS[explode('.', $permission)[1]] ?? '' }}</b> on <b>{{ \App\Support\Access::moduleLabel(explode('.', $permission)[0]) }}</b>.
        @else
            this super-admin area.
        @endif
        Ask a super admin if you need it.
    </p>
    <a class="btn btn-red" href="{{ route('admin.dashboard') }}">Back to dashboard</a>
</div>
@endsection
