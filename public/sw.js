/* NTK service worker: one file, used by two apps.
   sw.js?app=portal  → "NTK IT Wing" (scope /portal)
   sw.js?app=admin   → "NTK Admin"   (scope /admin)
   Pages are always fetched fresh (they show signed-in data); only the offline page,
   icons, styles and scripts are kept so the app opens quickly and says so when offline. */
const APP = new URL(self.location).searchParams.get('app') === 'admin' ? 'admin' : 'portal';
const VERSION = 'v1';
const CACHE = `ntk-${APP}-${VERSION}`;
const BASE = new URL('./', self.location).href;           // where the site lives (works in a sub-folder too)
const OFFLINE = BASE + 'offline.html?app=' + APP;
const SHELL = [OFFLINE, BASE + `icons/${APP}-192.png`, BASE + 'icons/badge-72.png'];

self.addEventListener('install', (e) => {
    e.waitUntil(caches.open(CACHE).then((c) => c.addAll(SHELL)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (e) => {
    e.waitUntil(caches.keys()
        .then((keys) => Promise.all(keys.filter((k) => k.startsWith(`ntk-${APP}-`) && k !== CACHE).map((k) => caches.delete(k))))
        .then(() => self.clients.claim()));
});

const isAsset = (url) => url.origin === location.origin && /\/(css|js|icons|images)\//.test(url.pathname)
    || /^https:\/\/fonts\.(googleapis|gstatic)\.com$/.test(url.origin);

self.addEventListener('fetch', (e) => {
    const req = e.request;
    if (req.method !== 'GET') return;
    const url = new URL(req.url);

    // Pages: network first; the offline page when there is no connection.
    if (req.mode === 'navigate') {
        e.respondWith(fetch(req).catch(() => caches.match(OFFLINE)));
        return;
    }
    // Styles, scripts, icons, fonts: answer from the cache, refresh in the background.
    if (isAsset(url)) {
        e.respondWith(caches.open(CACHE).then(async (c) => {
            const hit = await c.match(req);
            const net = fetch(req).then((res) => { if (res.ok || res.type === 'opaque') c.put(req, res.clone()); return res; }).catch(() => hit);
            return hit || net;
        }));
    }
});

/* ---------- Push notifications ---------- */
self.addEventListener('push', (e) => {
    let d = {};
    try { d = e.data ? e.data.json() : {}; } catch (_) { d = { body: e.data && e.data.text() }; }
    const title = d.title || (APP === 'admin' ? 'NTK Admin' : 'NTK IT Wing');
    e.waitUntil(self.registration.showNotification(title, {
        body: d.body || '',
        icon: d.icon || BASE + `icons/${APP}-192.png`,
        badge: BASE + 'icons/badge-72.png',
        tag: d.tag || undefined,
        renotify: !!d.tag,
        data: { url: d.url || (BASE + (APP === 'admin' ? 'admin' : 'portal')) },
    }));
});

self.addEventListener('notificationclick', (e) => {
    e.notification.close();
    const target = new URL(e.notification.data && e.notification.data.url || BASE, self.location).href;
    e.waitUntil(self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((list) => {
        for (const w of list) {
            if (w.url === target && 'focus' in w) return w.focus();
        }
        const mine = list.find((w) => w.url.startsWith(self.registration.scope) && 'navigate' in w);
        return mine ? mine.navigate(target).then((w) => w && w.focus()) : self.clients.openWindow(target);
    }));
});
