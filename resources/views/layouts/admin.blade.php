<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · NTK Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Anek+Tamil:wght@500;600;700;800&family=Mukta+Malar:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ site_image('symbol', 'election-symbol.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    @php $pushOn = \App\Support\Push::on(); @endphp
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#14161a">
    <link rel="manifest" href="{{ route('pwa.manifest', 'admin') }}" crossorigin="use-credentials">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="NTK Admin">
    <link rel="apple-touch-icon" href="{{ asset('icons/admin-180.png') }}">
    <meta name="ntk-pwa" data-sw="{{ asset('sw.js') }}?app=admin" data-scope="{{ url('admin') }}" data-push="{{ $pushOn && auth()->check() ? '1' : '0' }}"
        data-key="{{ $pushOn ? \App\Support\WebPush::publicKey() : '' }}" data-sub="{{ route('admin.push.subscribe') }}" data-unsub="{{ route('admin.push.unsubscribe') }}">
    @stack('head')
</head>
<body>
@php
    $me = auth()->user();
    $unreadCount = $me->canAccess('messages.view') ? \App\Models\Message::where('is_read', false)->count() : 0;
    $pendingCadres = $me->canAccess('cadres.view') ? \App\Models\Cadre::where('status', 'pending')->count() : 0;
    $openFlags = $me->canAccess('forum.view') ? \App\Models\ForumFlag::whereNull('resolved_at')->count() : 0;
    $newSuggestions = $me->canAccess('suggestions.view') ? \App\Models\Suggestion::where('status', 'new')->count() : 0;

    // Sidebar menu, grouped by job: [key => [label, icon, [[route, icon, label, permission, active-pattern, badge]]]].
    // Items the role cannot open are left out; empty groups are hidden.
    $menu = [
        'site' => ['Website pages', 'home', [
            ['admin.banner.index', 'film', 'Home banner', 'banner.view', 'admin.banner.*', null],
            ['admin.schemes.index', 'scroll', 'Schemes', 'schemes.view', 'admin.schemes.*', null],
            ['admin.categories.index', 'tag', 'Topics', 'categories.view', 'admin.categories.*', null],
            ['admin.leaders.index', 'people', 'Leaders', 'leaders.view', 'admin.leaders.*', null],
            ['admin.pages.index', 'read', 'CMS Pages', 'pages.view', 'admin.pages.*', null],
        ]],
        'media' => ['Photos & videos', 'film', [
            ['admin.videos.index', 'play', 'Videos & Speeches', 'videos.view', 'admin.videos.*', null],
            ['admin.gallery.index', 'image', 'Gallery Photos', 'gallery.view', 'admin.gallery.*', null],
            ['admin.albums.index', 'folder', 'Albums', 'albums.view', 'admin.albums.*', null],
        ]],
        'inbox' => ['Inbox', 'mail', [
            ['admin.messages.index', 'mail', 'Messages & Join requests', 'messages.view', 'admin.messages.*', $unreadCount ?: null],
        ]],
        'cadres' => ['Cadres & forum', 'people', [
            ['admin.cadres.index', 'user', 'Cadres', 'cadres.view', 'admin.cadres.*', $pendingCadres ?: null],
            ['admin.forum.index', 'chat', 'Forum discussions', 'forum.view', 'admin.forum.*', $openFlags ?: null],
            ['admin.boards.index', 'tag', 'Forum boards', 'boards.view', 'admin.boards.*', null],
            ['admin.suggestions.index', 'bulb', 'Suggestions', 'suggestions.view', 'admin.suggestions.*', $newSuggestions ?: null],
        ]],
        'itwing' => ['IT Wing content', 'mic', [
            ['admin.updates.index', 'calendar', 'Daily updates', 'updates.view', 'admin.updates.*', null],
            ['admin.announcements.index', 'mic', 'Announcements', 'announcements.view', 'admin.announcements.*', null],
            ['admin.resources.index', 'folder', 'Resource library', 'resources.view', 'admin.resources.*', null],
            ['admin.knowledge.index', 'shield', 'Facts & knowledge', 'knowledge.view', 'admin.knowledge.*', null],
        ]],
        'reports' => ['Reports', 'grid', [
            ['admin.reports', 'grid', 'Portal reports', 'reports.view', 'admin.reports', null],
            ['admin.activity', 'clock', 'Activity log', 'activity.view', 'admin.activity', null],
        ]],
        'settings' => ['Settings & access', 'gear', [
            ['admin.settings', 'gear', 'Site settings', 'settings.view', 'admin.settings', null],
            ['admin.mail.index', 'mail', 'Email (SMTP)', 'mail.view', 'admin.mail.*', null],
            ['admin.push.index', 'bell', 'Push notifications', 'push.view', 'admin.push.*', null],
            ['admin.users.index', 'user', 'Users', 'users.view', 'admin.users.*', null],
            ['admin.roles.index', 'shield', 'Roles & permissions', 'roles.view', 'admin.roles.*', null],
        ]],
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
            <label class="side-find">@icon('search')<input type="search" placeholder="Find a menu…" aria-label="Find a menu" data-side-find></label>
            <a href="{{ route('admin.dashboard') }}" class="solo {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">@icon('grid')<span>Dashboard</span></a>
            @foreach($menu as $key => [$glabel, $gicon, $items])
                @php($items = array_filter($items, fn ($i) => $me->canAccess($i[3])))
                @continue(! $items)
                @php($here = collect($items)->contains(fn ($i) => request()->routeIs($i[4])))
                @php($sum = collect($items)->sum(fn ($i) => (int) $i[5]))
                <details class="grp {{ $here ? 'here' : '' }}" data-grp="{{ $key }}" @if($here) open @endif>
                    <summary>@icon($gicon)<span>{{ $glabel }}</span>@if($sum)<em class="badge gsum">{{ $sum }}</em>@endif @icon('down')</summary>
                    <div class="grp-items">
                        @foreach($items as [$route, $icon, $label, $perm, $match, $badge])
                            <a href="{{ route($route) }}" class="{{ request()->routeIs($match) ? 'active' : '' }}">
                                @icon($icon)<span>{{ $label }}</span>@if($badge)<em class="badge">{{ $badge }}</em>@endif
                            </a>
                        @endforeach
                    </div>
                </details>
            @endforeach
            <p class="side-none" hidden>No menu matches.</p>
        </nav>

        <div class="side-foot">
            <div class="me">
                <span class="avatar">{{ mb_strtoupper(mb_substr($me->name, 0, 1)) }}</span>
                <span class="who"><b>{{ $me->name }}</b><small>{{ $me->role_label }}</small></span>
            </div>
            <div class="foot-links">
                @if($pushOn)<button type="button" data-push-toggle hidden data-on="Notifications on" data-off="Turn on notifications" data-blocked="Notifications blocked" data-needinstall="Turn on notifications" data-ios="On iPhone: tap Share, then Add to Home Screen. Open NTK Admin from the Home Screen and turn notifications on there." title="Notifications on this device">@icon('bell')<span data-push-label>Turn on notifications</span></button>@endif
                <button type="button" data-pwa-install hidden data-ios="On iPhone: tap Share, then Add to Home Screen." title="Install NTK Admin as an app">@icon('install')<span>Install app</span></button>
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
// Sidebar groups: remember which are open; the group of the current page is always open. Filter box finds a menu.
(() => {
    const KEY = 'ntk-admin-groups', groups = [...document.querySelectorAll('.side-nav .grp')];
    let saved = {}; try { saved = JSON.parse(localStorage.getItem(KEY)) || {}; } catch (e) {}
    groups.forEach(g => {
        if (!g.classList.contains('here') && saved[g.dataset.grp]) g.open = true;
        g.addEventListener('toggle', () => { if (find.value) return; saved[g.dataset.grp] = g.open; localStorage.setItem(KEY, JSON.stringify(saved)); });
    });
    const find = document.querySelector('[data-side-find]'), none = document.querySelector('.side-none');
    const state = new Map(groups.map(g => [g, g.open]));
    find?.addEventListener('input', () => {
        const q = find.value.trim().toLowerCase();
        let hits = 0;
        groups.forEach(g => {
            if (!q) { g.hidden = false; g.open = state.get(g); g.querySelectorAll('a').forEach(a => a.hidden = false); return; }
            const gl = g.querySelector('summary span').textContent.toLowerCase().includes(q);
            let n = 0;
            g.querySelectorAll('.grp-items a').forEach(a => { const ok = gl || a.textContent.toLowerCase().includes(q); a.hidden = !ok; n += ok; });
            g.hidden = !n; if (n) g.open = true; hits += n;
        });
        const dash = document.querySelector('.side-nav .solo'); dash.hidden = q && !'dashboard'.includes(q); hits += dash.hidden ? 0 : 1;
        none.hidden = !q || hits > 0;
    });
    find?.addEventListener('focus', () => groups.forEach(g => state.set(g, g.open)));
    find?.addEventListener('keydown', e => { if (e.key === 'Enter') { const a = [...document.querySelectorAll('.side-nav a')].find(a => !a.hidden && !a.closest('[hidden]')); if (a) location.href = a.href; } if (e.key === 'Escape') { find.value = ''; find.dispatchEvent(new Event('input')); } });
})();
// Tab rows: one line, scroll sideways, arrows when there is more
document.querySelectorAll('.content .tabs').forEach((row) => {
    const wrap = document.createElement('div'); wrap.className = 'hs';
    row.parentNode.insertBefore(wrap, row); wrap.appendChild(row);
    const mk = (dir, d) => { const b = document.createElement('button'); b.type = 'button'; b.className = 'hs-btn ' + dir; b.setAttribute('aria-label', dir === 'prev' ? 'Scroll left' : 'Scroll right');
        b.innerHTML = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="' + d + '"/></svg>'; wrap.appendChild(b); return b; };
    const prev = mk('prev', 'M15 6l-6 6 6 6'), next = mk('next', 'M9 6l6 6-6 6');
    const sync = () => { const max = row.scrollWidth - row.clientWidth; prev.hidden = row.scrollLeft <= 2; next.hidden = row.scrollLeft >= max - 2; };
    prev.addEventListener('click', () => row.scrollBy({ left: -Math.max(160, row.clientWidth * .7), behavior: 'smooth' }));
    next.addEventListener('click', () => row.scrollBy({ left: Math.max(160, row.clientWidth * .7), behavior: 'smooth' }));
    row.addEventListener('scroll', sync, { passive: true }); addEventListener('resize', sync);
    const on = row.querySelector('.on'); if (on) row.scrollLeft = Math.max(0, on.offsetLeft - row.clientWidth / 2 + on.offsetWidth / 2);
    sync();
});
// Confirm destructive actions
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
// Photos: shrink big camera photos in the browser before upload (a 6 MB phone photo becomes a few hundred KB),
// so saving is quick on slow connections and hosting. Then show the preview.
(() => {
    const MAX = 1920, Q = 0.85;
    const shrink = (file) => new Promise((done) => {
        if (!/^image\/(jpeg|png|webp)$/.test(file.type) || file.size < 350 * 1024) return done(file);
        const url = URL.createObjectURL(file), img = new Image();
        img.onerror = () => { URL.revokeObjectURL(url); done(file); };
        img.onload = () => {
            URL.revokeObjectURL(url);
            const k = Math.min(1, MAX / Math.max(img.naturalWidth, img.naturalHeight));
            const c = document.createElement('canvas');
            c.width = Math.round(img.naturalWidth * k); c.height = Math.round(img.naturalHeight * k);
            c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
            const type = file.type === 'image/png' ? 'image/png' : 'image/jpeg'; // PNG keeps its transparency (logos)
            c.toBlob((b) => {
                if (!b || b.size >= file.size) return done(file);
                const name = type === 'image/jpeg' ? file.name.replace(/\.(png|webp|jpe?g)$/i, '') + '.jpg' : file.name;
                done(new File([b], name, { type, lastModified: Date.now() }));
            }, type, Q);
        };
        img.src = url;
    });
    document.querySelectorAll('input[type=file][accept^="image"]').forEach((inp) => inp.addEventListener('change', async () => {
        const form = inp.form, files = [...inp.files];
        if (!files.length) return;
        form?.classList.add('preparing');
        try {
            const out = await Promise.all(files.map(shrink));
            if (out.some((f, i) => f !== files[i]) && window.DataTransfer) {
                const dt = new DataTransfer(); out.forEach((f) => dt.items.add(f)); inp.files = dt.files;
            }
        } catch (e) { /* keep the original files */ }
        form?.classList.remove('preparing');
        const img = inp.dataset.preview && document.getElementById(inp.dataset.preview);
        if (img && inp.files[0]) { img.src = URL.createObjectURL(inp.files[0]); img.style.display = 'block'; }
    }));
})();
// Saving: show that the form is being sent and stop double clicks
document.querySelectorAll('.main form[method=post], .main form[method=POST]').forEach((f) => f.addEventListener('submit', (e) => {
    if (e.defaultPrevented) return;
    if (f.classList.contains('preparing')) { e.preventDefault(); return; } // a photo is still being prepared
    if (f.classList.contains('saving')) { e.preventDefault(); return; }
    f.classList.add('saving');
    const btn = e.submitter || f.querySelector('button[type=submit], button:not([type])');
    if (btn && btn.closest('form') === f) setTimeout(() => { btn.dataset.label = btn.innerHTML; btn.disabled = true; btn.innerHTML = '<span class="spin"></span> ' + (f.enctype === 'multipart/form-data' && [...f.querySelectorAll('input[type=file]')].some(i => i.files.length) ? 'Uploading…' : 'Saving…'); }, 0);
}));
// coming back with the browser's Back button: make the buttons usable again
addEventListener('pageshow', () => document.querySelectorAll('form.saving').forEach((f) => {
    f.classList.remove('saving');
    f.querySelectorAll('button[data-label]').forEach((b) => { b.disabled = false; b.innerHTML = b.dataset.label; });
}));
</script>
@stack('scripts')
<script src="{{ asset('js/pwa.js') }}?v={{ filemtime(public_path('js/pwa.js')) }}" defer></script>
</body>
</html>
