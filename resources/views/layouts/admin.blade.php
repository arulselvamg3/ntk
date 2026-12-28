<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · NTK Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Anek+Tamil:wght@600;700;800&family=Mukta+Malar:wght@400;600;700;800&family=Catamaran:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ site_image('symbol', 'election-symbol.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    @stack('head')
</head>
<body>
@php
    $me = auth()->user();
    $unreadCount = $me->canAccess('messages.view') ? \App\Models\Message::where('is_read', false)->count() : 0;
    // One sidebar link, rendered only when the user's role allows the module.
    $nav = function (string $route, string $label, string $perm, ?string $match = null) use ($me) {
        if (! $me->canAccess($perm)) {
            return '';
        }
        $on = request()->routeIs($match ?? $route) ? 'active' : '';

        return '<a href="'.route($route).'" class="'.$on.'">'.$label.'</a>';
    };
    $content = $nav('admin.schemes.index', '📜 Schemes', 'schemes.view', 'admin.schemes.*')
        .$nav('admin.categories.index', '🗂️ Topics', 'categories.view', 'admin.categories.*')
        .$nav('admin.videos.index', '🎬 Videos &amp; Speeches', 'videos.view', 'admin.videos.*')
        .$nav('admin.gallery.index', '🖼️ Gallery Photos', 'gallery.view', 'admin.gallery.*')
        .$nav('admin.albums.index', '📁 Albums', 'albums.view', 'admin.albums.*')
        .$nav('admin.pages.index', '📄 CMS Pages', 'pages.view', 'admin.pages.*')
        .$nav('admin.leaders.index', '👥 Leaders', 'leaders.view', 'admin.leaders.*');
    $access = $nav('admin.users.index', '👤 Users', 'users.view', 'admin.users.*')
        .$nav('admin.roles.index', '🛡️ Roles &amp; Permissions', 'roles.view', 'admin.roles.*')
        .$nav('admin.activity', '🕑 Activity Log', 'activity.view');
@endphp
<div class="wrap">
    <aside class="side" id="side">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <span class="brand-logo"><img src="{{ site_image('logo', 'ntk-logo.png') }}" alt="{{ $site['site_name'] ?? 'Naam Tamilar Katchi' }}"></span>
            <small>Content Manager</small>
        </a>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
        @if($content)<h6>Content</h6>{!! $content !!}@endif
        @allowed('messages.view')
            <h6>People</h6>
            <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">✉️ Messages &amp; Joins @if($unreadCount)<span class="badge">{{ $unreadCount }}</span>@endif</a>
        @endallowed
        @if($access)<h6>Access control</h6>{!! $access !!}@endif
        <h6>System</h6>
        {!! $nav('admin.settings', '⚙️ Site Settings', 'settings.view') !!}
        <a href="{{ route('admin.password') }}" class="{{ request()->routeIs('admin.password') ? 'active' : '' }}">🔑 My Password</a>
        <a href="{{ route('home') }}" target="_blank">🌐 View Website ↗</a>
    </aside>
    <div class="main">
        <div class="top">
            <div style="display:flex;gap:10px;align-items:center">
                <button class="btn btn-light menu-btn" onclick="document.getElementById('side').classList.toggle('open')">☰</button>
                <h1>@yield('title', 'Dashboard')</h1>
            </div>
            <div class="who">
                @yield('actions')
                <span class="me"><b>{{ $me->name }}</b><small>{{ $me->role_label }}</small></span>
                <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-light btn-sm">Logout</button></form>
            </div>
        </div>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-error">
                @if($errors->count() === 1){{ $errors->first() }}@else Please fix the following:<ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
            </div>
        @endif
        @yield('content')
    </div>
</div>
<script>
// Confirm destructive actions
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
// Live image preview for file inputs
document.querySelectorAll('input[type=file][data-preview]').forEach(inp => inp.addEventListener('change', () => {
    const img = document.getElementById(inp.dataset.preview);
    if (img && inp.files[0]) { img.src = URL.createObjectURL(inp.files[0]); img.style.display = 'block'; }
}));
</script>
@stack('scripts')
</body>
</html>
