<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · NTK Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Anek+Tamil:wght@500;600;700;800&family=Mukta+Malar:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ site_image('symbol', 'election-symbol.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    @stack('head')
</head>
<body>
@php
    $me = auth()->user();
    $unreadCount = $me->canAccess('messages.view') ? \App\Models\Message::where('is_read', false)->count() : 0;
    $pendingCadres = $me->canAccess('cadres.view') ? \App\Models\Cadre::where('status', 'pending')->count() : 0;
    $openFlags = $me->canAccess('forum.view') ? \App\Models\ForumFlag::whereNull('resolved_at')->count() : 0;
    $newSuggestions = $me->canAccess('suggestions.view') ? \App\Models\Suggestion::where('status', 'new')->count() : 0;

    // Sidebar menu: [group => [[route, icon, label, permission, active-pattern, badge]]]. Items the role cannot open are left out.
    $menu = [
        '' => [
            ['admin.dashboard', 'grid', 'Dashboard', null, 'admin.dashboard', null],
        ],
        'Content' => [
            ['admin.schemes.index', 'scroll', 'Schemes', 'schemes.view', 'admin.schemes.*', null],
            ['admin.categories.index', 'tag', 'Topics', 'categories.view', 'admin.categories.*', null],
            ['admin.videos.index', 'play', 'Videos & Speeches', 'videos.view', 'admin.videos.*', null],
            ['admin.gallery.index', 'image', 'Gallery Photos', 'gallery.view', 'admin.gallery.*', null],
            ['admin.albums.index', 'folder', 'Albums', 'albums.view', 'admin.albums.*', null],
            ['admin.pages.index', 'read', 'CMS Pages', 'pages.view', 'admin.pages.*', null],
            ['admin.leaders.index', 'people', 'Leaders', 'leaders.view', 'admin.leaders.*', null],
        ],
        'People' => [
            ['admin.messages.index', 'mail', 'Messages & Joins', 'messages.view', 'admin.messages.*', $unreadCount ?: null],
        ],
        'IT Wing portal' => [
            ['admin.cadres.index', 'people', 'Cadres', 'cadres.view', 'admin.cadres.*', $pendingCadres ?: null],
            ['admin.resources.index', 'folder', 'Resource Library', 'resources.view', 'admin.resources.*', null],
            ['admin.knowledge.index', 'shield', 'Facts & Knowledge', 'knowledge.view', 'admin.knowledge.*', null],
            ['admin.updates.index', 'calendar', 'Daily Updates', 'updates.view', 'admin.updates.*', null],
            ['admin.announcements.index', 'mic', 'Announcements', 'announcements.view', 'admin.announcements.*', null],
            ['admin.forum.index', 'chat', 'Forum', 'forum.view', 'admin.forum.*', $openFlags ?: null],
            ['admin.boards.index', 'tag', 'Forum Boards', 'boards.view', 'admin.boards.*', null],
            ['admin.suggestions.index', 'bulb', 'Suggestions', 'suggestions.view', 'admin.suggestions.*', $newSuggestions ?: null],
            ['admin.reports', 'grid', 'Portal Reports', 'reports.view', 'admin.reports', null],
        ],
        'Access control' => [
            ['admin.users.index', 'user', 'Users', 'users.view', 'admin.users.*', null],
            ['admin.roles.index', 'shield', 'Roles & Permissions', 'roles.view', 'admin.roles.*', null],
            ['admin.activity', 'clock', 'Activity Log', 'activity.view', 'admin.activity', null],
        ],
        'System' => [
            ['admin.settings', 'gear', 'Site Settings', 'settings.view', 'admin.settings', null],
        ],
    ];
@endphp
<div class="scrim" id="scrim"></div>
<div class="wrap">
    <aside class="side" id="side" aria-label="Admin menu">
        <div class="side-head">
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-logo"><img src="{{ site_image('logo', 'ntk-emblem.png') }}" alt=""></span>
                <span class="brand-name"><b>{{ $site['site_name_ta'] ?? 'நாம் தமிழர் கட்சி' }}</b><small>Content Manager</small></span>
            </a>
            <button class="side-close" type="button" aria-label="Close menu" data-side-close>@icon('close')</button>
        </div>

        <nav class="side-nav">
            @foreach($menu as $group => $items)
                @php($items = array_filter($items, fn ($i) => $me->canAccess($i[3])))
                @if($items)
                    @if($group)<h6>{{ $group }}</h6>@endif
                    @foreach($items as [$route, $icon, $label, $perm, $match, $badge])
                        <a href="{{ route($route) }}" class="{{ request()->routeIs($match) ? 'active' : '' }}">
                            @icon($icon)<span>{{ $label }}</span>@if($badge)<em class="badge">{{ $badge }}</em>@endif
                        </a>
                    @endforeach
                @endif
            @endforeach
        </nav>

        <div class="side-foot">
            <div class="me">
                <span class="avatar">{{ mb_strtoupper(mb_substr($me->name, 0, 1)) }}</span>
                <span class="who"><b>{{ $me->name }}</b><small>{{ $me->role_label }}</small></span>
            </div>
            <div class="foot-links">
                <a href="{{ route('admin.password') }}" class="{{ request()->routeIs('admin.password') ? 'active' : '' }}" title="My password">@icon('key')<span>Password</span></a>
                <a href="{{ rtrim(route('home'), '/') }}/" target="_blank" rel="noopener" title="View website">@icon('external')<span>Website</span></a>
                <form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit" title="Sign out">@icon('logout')<span>Sign out</span></button></form>
            </div>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="menu-btn" type="button" aria-label="Open menu" aria-controls="side" data-side-open>@icon('menu')</button>
            <div class="topbar-title">
                <small>NTK Content Manager</small>
                <h1>@yield('title', 'Dashboard')</h1>
            </div>
            <div class="topbar-actions">@yield('actions')</div>
        </header>

        <div class="content">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if($errors->any())
                <div class="alert alert-error">
                    @if($errors->count() === 1){{ $errors->first() }}@else Please fix the following:<ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script>
// Sidebar drawer on small screens
(() => {
    const side = document.getElementById('side'), scrim = document.getElementById('scrim');
    const set = (open) => { side.classList.toggle('open', open); scrim.classList.toggle('open', open); document.body.style.overflow = open ? 'hidden' : ''; };
    document.querySelector('[data-side-open]')?.addEventListener('click', () => set(true));
    document.querySelector('[data-side-close]')?.addEventListener('click', () => set(false));
    scrim.addEventListener('click', () => set(false));
    addEventListener('keydown', (e) => { if (e.key === 'Escape') set(false); });
})();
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
