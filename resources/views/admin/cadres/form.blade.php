@extends('layouts.admin')
@section('title', $item->exists ? 'Edit cadre: '.$item->name : 'Add cadre')
@section('content')
<form method="post" action="{{ $item->exists ? route('admin.cadres.update', $item) : route('admin.cadres.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="box">
            <div class="row2">
                <div class="field"><label>Name *</label><input type="text" name="name" value="{{ old('name', $item->name) }}" required></div>
                <div class="field"><label>Mobile number *</label><input type="text" name="phone" value="{{ old('phone', $item->phone) }}" required><div class="hint">The cadre signs in with this number.</div></div>
            </div>
            <div class="row2">
                <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email', $item->email) }}"></div>
                <div class="field"><label>Party membership number</label><input type="text" name="member_id" value="{{ old('member_id', $item->member_id) }}"></div>
            </div>
            <div class="row2">
                <div class="field"><label>District</label><select name="district"><option value="">—</option>@foreach(\App\Support\Portal::districts() as $d)<option @selected(old('district', $item->district) === $d)>{{ $d }}</option>@endforeach</select></div>
                <div class="field"><label>Assembly constituency</label><input type="text" name="constituency" value="{{ old('constituency', $item->constituency) }}"></div>
            </div>
            <div class="field"><label>Skills / about</label><textarea name="about" rows="3">{{ old('about', $item->about) }}</textarea></div>
            <div class="row2">
                @foreach(['youtube' => 'YouTube', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'x' => 'X (Twitter)'] as $k => $label)
                    <div class="field"><label>{{ $label }}</label><input type="url" name="socials[{{ $k }}]" value="{{ old('socials.'.$k, $item->socials[$k] ?? '') }}" placeholder="https://"></div>
                @endforeach
            </div>
        </div>
        <div class="box">
            <div class="field"><label>Status *</label>
                <select name="status">@foreach(\App\Support\Portal::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', $item->status) === $k)>{{ $v }}</option>@endforeach</select>
                <div class="hint">Only verified cadres can open the portal.</div></div>
            <div class="field"><label>Portal role *</label>
                <select name="level">@foreach(\App\Support\Portal::LEVELS as $k => $v)<option value="{{ $k }}" @selected(old('level', $item->level) === $k)>{{ $v }}</option>@endforeach</select>
                <div class="hint"><b>Member</b>: library, facts, forum, suggestions.<br><b>Content creator</b>: also creator-only resources.<br><b>Moderator</b>: also pins, locks and hides forum posts.</div></div>
            <div class="field"><label>Note to the cadre</label><textarea name="status_note" rows="3" placeholder="e.g. why the registration was not approved">{{ old('status_note', $item->status_note) }}</textarea></div>
            <div class="field"><label>{{ $item->exists ? 'New password' : 'Password *' }}</label><input type="text" name="password" autocomplete="new-password" {{ $item->exists ? '' : 'required' }} minlength="8">
                <div class="hint">{{ $item->exists ? 'Leave empty to keep the current password. Use this to reset a forgotten password.' : 'At least 8 characters. Tell the cadre in person or by phone.' }}</div></div>
            @if($item->exists)
                <p class="hint">Registered {{ $item->created_at->format('d M Y') }}@if($item->verified_at) · verified {{ $item->verified_at->format('d M Y') }}{{ $item->verifier ? ' by '.$item->verifier->name : '' }}@endif
                    @if($item->last_login_at)<br>Last sign-in {{ $item->last_login_at->diffForHumans() }}@endif</p>
            @endif
            <button class="btn btn-red">Save cadre</button> <a class="btn btn-light" href="{{ route('admin.cadres.index') }}">Cancel</a>
        </div>
    </div>
</form>
@endsection
