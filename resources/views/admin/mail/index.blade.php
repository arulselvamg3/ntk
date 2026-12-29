@extends('layouts.admin')
@section('title', 'Email (SMTP)')
@section('content')
@php($v = fn ($k, $d = '') => old($k, $s[$k] ?? $d))
@php($canEdit = auth()->user()->canAccess('mail.edit'))
<div class="mailstate {{ $ready ? 'on' : 'off' }}">
    @icon('mail')
    <div>
        <b>{{ $ready ? 'Email is ON' : 'Email is OFF' }}</b>
        <span>{{ $ready ? 'The website sends the emails switched on below.' : 'Nothing is sent. Fill in your SMTP details, tick "Send emails" and save when you are ready.' }}</span>
    </div>
</div>

<form method="post" action="{{ route('admin.mail.update') }}" autocomplete="off">
    @csrf @method('PUT')
    <div class="form-grid">
        <div>
            <div class="box">
                <h2>SMTP server</h2>
                <p class="hint" style="margin-top:0">Get these from your email provider (for example Gmail, Zoho, Brevo or your domain's mail). For Gmail use an "App password", not your normal password.</p>
                <div class="row2">
                    <div class="field"><label for="mail_host">SMTP host</label><input id="mail_host" type="text" name="mail_host" value="{{ $v('mail_host') }}" placeholder="smtp.gmail.com"></div>
                    <div class="field"><label for="mail_port">Port</label><input id="mail_port" name="mail_port" type="number" value="{{ $v('mail_port') }}" placeholder="587"></div>
                </div>
                <div class="field">
                    <label>Encryption</label>
                    <div class="seg-radio">
                        @foreach(['tls' => 'TLS (port 587)', 'ssl' => 'SSL (port 465)', 'none' => 'None'] as $k => $label)
                            <label><input type="radio" name="mail_encryption" value="{{ $k }}" @checked($v('mail_encryption', 'tls') === $k)> {{ $label }}</label>
                        @endforeach
                    </div>
                </div>
                <div class="row2">
                    <div class="field"><label for="mail_username">Username</label><input id="mail_username" type="text" name="mail_username" value="{{ $v('mail_username') }}" autocomplete="off"></div>
                    <div class="field">
                        <label for="mail_password">Password</label>
                        <input id="mail_password" name="mail_password" type="password" value="" autocomplete="new-password" placeholder="{{ $hasPassword ? 'Saved. Type only to change it' : '' }}">
                        @if($hasPassword)<label class="check" style="font-weight:400;margin:6px 0 0"><input type="checkbox" name="mail_password_clear" value="1"> Remove the saved password</label>@endif
                    </div>
                </div>
                <p class="hint">The password is stored encrypted and is never shown again.</p>
            </div>
            <div class="box">
                <h2>Sender and staff alerts</h2>
                <div class="row2">
                    <div class="field"><label for="mail_from_name">"From" name</label><input id="mail_from_name" type="text" name="mail_from_name" value="{{ $v('mail_from_name') }}" placeholder="NTK IT Wing"></div>
                    <div class="field"><label for="mail_from_address">"From" address</label><input id="mail_from_address" name="mail_from_address" type="email" value="{{ $v('mail_from_address') }}" placeholder="no-reply@yourdomain.com"></div>
                </div>
                <div class="field"><label for="mail_admin_to">Send staff alerts to</label><input id="mail_admin_to" name="mail_admin_to" type="email" value="{{ $v('mail_admin_to') }}" placeholder="{{ $s['email'] ?? 'office@yourdomain.com' }}">
                    <div class="hint">New cadres, messages and suggestions are announced to this address. Empty = the contact email from Site settings.</div></div>
            </div>
        </div>
        <div>
            <div class="box">
                <h2>Switch</h2>
                <label class="check big"><input type="checkbox" name="mail_enabled" value="1" @checked($v('mail_enabled') === '1')> Send emails from the website</label>
                <p class="hint">Off = nothing is sent, whatever is ticked below.</p>
            </div>
            <div class="box">
                <h2>Which emails</h2>
                @foreach(\App\Support\Mailer::TYPES as $type => [$label, $who])
                    <label class="check"><input type="checkbox" name="t_{{ $type }}" value="1" @checked($v('mail_t_'.$type, '1') === '1')> {{ $label }} <span class="pill {{ $who === 'Staff' ? 'gold' : '' }}">{{ $who }}</span></label>
                @endforeach
                <p class="hint">Cadre emails only go to cadres who gave an email address. "Forgot password" appears on the sign-in page only while it is switched on.</p>
            </div>
            @if($canEdit)<button class="btn btn-red">Save email settings</button>@else<span style="color:var(--muted)">View only: your role cannot change these.</span>@endif
        </div>
    </div>
</form>

@if($canEdit)
<div class="box" style="margin-top:20px">
    <h2>Send a test email</h2>
    <form method="post" action="{{ route('admin.mail.test') }}" class="filters">
        @csrf
        <input type="email" name="to" value="{{ old('to', auth()->user()->email) }}" placeholder="you@example.com" required aria-label="Send the test to">
        <button class="btn btn-light" @disabled(! $ready)>@icon('mail') Send test</button>
        @unless($ready)<span class="hint" style="margin:0">Save the settings with email ON first.</span>@endunless
    </form>
</div>
@endif

<div class="box" style="margin-top:20px">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:10px">
        <h2 style="margin:0">Sent emails</h2>
        <nav class="tabs" style="margin:0">
            <a href="{{ route('admin.mail.index') }}" class="{{ ! request('status') ? 'on' : '' }}">All</a>
            <a href="{{ route('admin.mail.index', ['status' => 'sent']) }}" class="{{ request('status') === 'sent' ? 'on' : '' }}">Sent</a>
            <a href="{{ route('admin.mail.index', ['status' => 'failed']) }}" class="{{ request('status') === 'failed' ? 'on' : '' }}">Failed</a>
        </nav>
    </div>
    <table>
        <tr><th>When</th><th>To</th><th>Email</th><th>Subject</th><th>Result</th></tr>
        @forelse($logs as $log)
            <tr>
                <td title="{{ $log->created_at }}">{{ $log->created_at?->diffForHumans() }}</td>
                <td>{{ $log->to }}</td>
                <td>{{ \App\Support\Mailer::TYPES[$log->type][0] ?? ucfirst(str_replace('_', ' ', $log->type)) }}</td>
                <td>{{ $log->subject }}</td>
                <td>@if($log->status === 'sent')<span class="pill on">sent</span>@else<span class="pill off" title="{{ $log->error }}">failed</span><div class="mailerr">{{ \Illuminate\Support\Str::limit($log->error, 160) }}</div>@endif</td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">No emails yet.</td></tr>
        @endforelse
    </table>
    {{ $logs->links() }}
</div>
@endsection
