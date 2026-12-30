<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · NTK</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Anek+Tamil:wght@500;600;700;800&family=Mukta+Malar:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ site_image('symbol', 'election-symbol.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <meta name="theme-color" content="#14161a">
    <link rel="manifest" href="{{ route('pwa.manifest', 'admin') }}" crossorigin="use-credentials">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="NTK Admin">
    <link rel="apple-touch-icon" href="{{ asset('icons/admin-180.png') }}">
    <meta name="ntk-pwa" data-sw="{{ asset('sw.js') }}?app=admin" data-scope="{{ url('admin') }}" data-push="0">
    <script src="{{ asset('js/pwa.js') }}?v={{ filemtime(public_path('js/pwa.js')) }}" defer></script>
</head>
<body class="login">
<form class="box" method="post" action="{{ route('admin.login') }}">
    @csrf
    <div style="text-align:center;margin-bottom:18px">
        <span class="brand-logo"><img src="{{ site_image('logo', 'ntk-emblem.png') }}" alt=""></span>
        <div class="login-party">{{ $site['site_name_ta'] ?? 'நாம் தமிழர் கட்சி' }}</div>
        <h2 style="margin:10px 0 0">NTK Content Manager</h2>
        <div style="color:var(--muted)">Sign in to manage the website</div>
    </div>
    <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" required></div>
    <label class="check"><input type="checkbox" name="remember" value="1"> Remember me</label>
    <button class="btn btn-red" style="width:100%;justify-content:center;padding:11px">Sign in</button>
    <p style="text-align:center;margin:14px 0 0"><a href="{{ rtrim(route('home'), '/') }}/">← Back to website</a></p>
</form>
</body>
</html>
