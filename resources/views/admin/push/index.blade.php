@extends('layouts.admin')
@section('title', 'Push notifications')
@section('content')
@php($v = fn ($k, $d = '') => old($k, $s[$k] ?? $d))
@php($canEdit = auth()->user()->canAccess('push.edit'))
<div class="mailstate {{ $on ? 'on' : 'off' }}">
    @icon('bell')
    <div>
        <b>{{ $on ? 'Notifications are ON' : 'Notifications are OFF' }}</b>
        <span>{{ $on ? 'Phones and computers that turned notifications on get the alerts ticked below.' : 'Nothing is sent. Tick "Send notifications" and save when you are ready.' }}</span>
    </div>
</div>

<div class="track-sum">
    <div><b>{{ $counts['cadre'] }}</b><span>cadre devices with notifications on</span></div>
    <div><b>{{ $counts['user'] }}</b><span>staff devices with notifications on</span></div>
    <div><b>{{ $mine }}</b><span>of my own devices</span></div>
</div>

<form method="post" action="{{ route('admin.push.update') }}">
    @csrf @method('PUT')
    <div class="form-grid">
        <div>
            <div class="box">
                <h2>Which alerts</h2>
                @foreach(\App\Support\Push::TYPES as $type => [$label, $who])
                    <label class="check"><input type="checkbox" name="t_{{ $type }}" value="1" @checked($v('push_t_'.$type, '1') === '1')> {{ $label }} <span class="pill {{ $who === 'Staff' ? 'gold' : '' }}">{{ $who }}</span></label>
                @endforeach
                <p class="hint">"New video" goes out when a published video or file is dated today. Staff alerts go only to staff whose role can open that page.</p>
            </div>
        </div>
        <div>
            <div class="box">
                <h2>Switch</h2>
                <label class="check big"><input type="checkbox" name="push_enabled" value="1" @checked($v('push_enabled') === '1')> Send notifications</label>
                <p class="hint">Off = nothing is sent, and the "Turn on notifications" button is hidden.</p>
            </div>
            <div class="box">
                <h2>How people get them</h2>
                <p class="hint" style="margin-top:0">Cadres: open the portal, tap their name → <b>Turn on notifications</b>, or <b>Install app</b> to add "NTK IT Wing" to the home screen.<br>
                Staff: in this menu, press <b>Turn on notifications</b> at the bottom of the left menu, or <b>Install app</b> for "NTK Admin".<br>
                iPhone: first Share → <b>Add to Home Screen</b>, open the app from the home screen, then turn notifications on (iOS 16.4 or newer).</p>
            </div>
            @if($canEdit)<button class="btn btn-red">Save</button>@else<span style="color:var(--muted)">View only: your role cannot change these.</span>@endif
        </div>
    </div>
</form>

@if($canEdit)
<div class="form-grid" style="margin-top:20px">
    <div class="box">
        <h2>Send a message to cadres</h2>
        <form method="post" action="{{ route('admin.push.send') }}">
            @csrf
            <div class="field"><label for="p_title">Title</label><input id="p_title" type="text" name="title" maxlength="80" value="{{ old('title') }}" required placeholder="இன்று மாலை 6 மணிக்கு நேரலை"></div>
            <div class="field"><label for="p_body">Message</label><textarea id="p_body" name="body" maxlength="200" rows="3" required>{{ old('body') }}</textarea></div>
            <div class="field"><label for="p_link">Opens (link)</label><input id="p_link" type="url" name="link" value="{{ old('link') }}" placeholder="{{ route('portal.dashboard') }}">
                <div class="hint">Empty = the cadre's dashboard.</div></div>
            <div class="row2">
                <div class="field"><label for="p_district">District</label>
                    <select id="p_district" name="district"><option value="">All districts</option>@foreach($districts as $d)<option @selected(old('district') === $d)>{{ $d }}</option>@endforeach</select></div>
                <div class="field"><label for="p_level">Level</label>
                    <select id="p_level" name="level"><option value="">All levels</option>@foreach(\App\Support\Portal::LEVELS as $k => $l)<option value="{{ $k }}" @selected(old('level') === $k)>{{ $l }}</option>@endforeach</select></div>
            </div>
            <button class="btn btn-red" @disabled(! $on)>@icon('bell') Send now</button>
            @unless($on)<span class="hint" style="margin:0 0 0 8px">Switch notifications on first.</span>@endunless
        </form>
    </div>
    <div class="box">
        <h2>Test on my device</h2>
        <p class="hint" style="margin-top:0">Turn notifications on in this browser (left menu, bottom), then press the button.</p>
        <form method="post" action="{{ route('admin.push.test') }}">@csrf<button class="btn btn-light" @disabled(! $on)>@icon('bell') Send me a test</button></form>
    </div>
</div>
@endif

<div class="box" style="margin-top:20px">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:10px">
        <h2 style="margin:0">Sent notifications</h2>
        <form class="filters" method="get" style="margin:0"><input type="search" name="q" value="{{ request('q') }}" placeholder="Search title or message" aria-label="Search"><button class="btn btn-light">@icon('search') Search</button></form>
    </div>
    <table>
        <tr><th>When</th><th>Alert</th><th>Message</th><th>To</th><th>Result</th></tr>
        @forelse($logs as $log)
            <tr>
                <td title="{{ $log->created_at }}">{{ $log->created_at?->diffForHumans() }}</td>
                <td>{{ \App\Support\Push::TYPES[$log->type][0] ?? ['broadcast' => 'Message from the IT Wing', 'test' => 'Test'][$log->type] ?? $log->type }}@if($log->sent_by)<div class="hint" style="margin:0">by {{ $log->sent_by }}</div>@endif</td>
                <td><b>{{ $log->title }}</b><div>{{ \Illuminate\Support\Str::limit($log->body, 120) }}</div></td>
                <td>{{ $log->audience }}</td>
                <td><span class="pill on">{{ $log->sent }} sent</span>@if($log->failed) <span class="pill off">{{ $log->failed }} failed</span>@endif</td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">Nothing sent yet.</td></tr>
        @endforelse
    </table>
    {{ $logs->links() }}
</div>
@endsection
