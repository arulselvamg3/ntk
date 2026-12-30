/* Installable app + push notifications, for both apps.
   Reads <meta name="ntk-pwa" data-sw data-scope data-key data-sub data-unsub data-push>.
   Buttons:  [data-pwa-install]  shows when the browser can install (or the iPhone hint applies)
             [data-push-toggle]  turns notifications on/off for this device; [data-push-label] holds its text,
                                 data-on / data-off / data-blocked hold the words. */
(() => {
    const cfg = document.querySelector('meta[name="ntk-pwa"]');
    if (!cfg || !('serviceWorker' in navigator)) return;
    const d = cfg.dataset;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const standalone = matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;

    const ready = navigator.serviceWorker.register(d.sw, { scope: d.scope }).then(() => navigator.serviceWorker.ready).catch(() => null);

    /* ---------- Install ---------- */
    let deferred = null;
    const installBtns = [...document.querySelectorAll('[data-pwa-install]')];
    const showInstall = (on) => installBtns.forEach((b) => { b.hidden = !on; });
    showInstall(false);
    addEventListener('beforeinstallprompt', (e) => { e.preventDefault(); deferred = e; showInstall(true); });
    addEventListener('appinstalled', () => { deferred = null; showInstall(false); });
    if (isIOS && !standalone) showInstall(true);
    installBtns.forEach((b) => b.addEventListener('click', async (e) => {
        e.preventDefault();
        if (deferred) {
            deferred.prompt();
            await deferred.userChoice.catch(() => null);
            deferred = null; showInstall(false);
        } else if (isIOS) {
            alert(b.dataset.ios || 'Tap the Share button, then "Add to Home Screen".');
        }
    }));

    /* ---------- Notifications ---------- */
    const toggles = [...document.querySelectorAll('[data-push-toggle]')];
    if (!toggles.length) return;
    const canPush = d.push === '1' && 'PushManager' in window && 'Notification' in window;
    // iPhone: push works only inside the installed app.
    if (!canPush || (isIOS && !standalone)) {
        toggles.forEach((t) => {
            if (canPush || (isIOS && d.push === '1')) { t.hidden = false; t.dataset.state = 'install'; label(t, t.dataset.needinstall || t.dataset.off); }
            else t.hidden = true;
        });
        if (isIOS && d.push === '1') toggles.forEach((t) => t.addEventListener('click', (e) => { e.preventDefault(); alert(t.dataset.ios || 'Add this app to your Home Screen first, open it from there, then turn notifications on.'); }));
        return;
    }

    function label(t, text) { const l = t.querySelector('[data-push-label]') || t; l.textContent = text; }
    const keyBytes = (b64) => {
        const s = atob((b64 + '='.repeat((4 - b64.length % 4) % 4)).replace(/-/g, '+').replace(/_/g, '/'));
        return Uint8Array.from(s, (c) => c.charCodeAt(0));
    };
    const post = (url, body) => fetch(url, {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify(body),
    }).then((r) => { if (!r.ok) throw new Error('HTTP ' + r.status); return r; });

    const paint = (sub) => toggles.forEach((t) => {
        t.hidden = false;
        const blocked = Notification.permission === 'denied';
        t.dataset.state = sub ? 'on' : (blocked ? 'blocked' : 'off');
        t.classList.toggle('is-on', !!sub);
        t.setAttribute('aria-pressed', sub ? 'true' : 'false');
        label(t, sub ? t.dataset.on : (blocked ? t.dataset.blocked : t.dataset.off));
    });

    ready.then(async (reg) => {
        if (!reg) { toggles.forEach((t) => { t.hidden = true; }); return; }
        let sub = await reg.pushManager.getSubscription();
        // Keep the server's copy fresh (it is dropped when a phone changes its address).
        if (sub) post(d.sub, sub.toJSON()).catch(() => {});
        paint(sub);

        toggles.forEach((t) => t.addEventListener('click', async (e) => {
            e.preventDefault();
            if (t.dataset.busy) return;
            t.dataset.busy = '1';
            try {
                if (sub) {
                    const endpoint = sub.endpoint;
                    await sub.unsubscribe();
                    sub = null;
                    await post(d.unsub, { endpoint }).catch(() => {});
                } else {
                    if (Notification.permission === 'denied') { alert(t.dataset.blockedhelp || 'Notifications are blocked. Allow them in the browser site settings (the lock icon next to the address).'); return; }
                    const perm = await Notification.requestPermission();
                    if (perm !== 'granted') { paint(null); return; }
                    sub = await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: keyBytes(d.key) });
                    await post(d.sub, sub.toJSON());
                }
                paint(sub);
            } catch (err) {
                alert((t.dataset.fail || 'Could not change notifications') + ' (' + err.message + ')');
                paint(sub);
            } finally {
                delete t.dataset.busy;
            }
        }));
    });
})();
