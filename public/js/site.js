/* Naam Tamilar Katchi — site interactions (no dependencies) */
(() => {
    const $ = (s, el = document) => el.querySelector(s);
    const $$ = (s, el = document) => [...el.querySelectorAll(s)];
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const lang = document.documentElement.lang || 'ta';

    /* ---------- header turns solid after scrolling past the hero ---------- */
    const header = $('.header');
    // The page also gets "scrolled" so sticky bars (topic chips, tabs) follow the shorter solid header.
    const onScrollHeader = () => {
        const solid = scrollY > 40;
        header && header.classList.toggle('solid', solid);
        document.documentElement.classList.toggle('scrolled', solid);
    };
    addEventListener('scroll', onScrollHeader, { passive: true });
    onScrollHeader();

    /* ---------- mobile drawer ---------- */
    const nav = $('#site-nav'), scrim = $('.scrim');
    const setNav = (open) => {
        nav?.classList.toggle('open', open);
        scrim?.classList.toggle('open', open);
        $('.menu-btn')?.setAttribute('aria-expanded', open);
        document.body.style.overflow = open ? 'hidden' : '';
        document.body.classList.toggle('nav-open', open);
    };
    $('.menu-btn')?.addEventListener('click', () => setNav(true));
    $('.nav-close')?.addEventListener('click', () => setNav(false));
    scrim?.addEventListener('click', () => setNav(false));

    /* ---------- bigger text (remembered) ---------- */
    const sizes = ['', 'text-lg', 'text-xl'];
    let size = +(localStorage.getItem('ntk-size') || 0);
    const applySize = () => {
        document.documentElement.classList.remove('text-lg', 'text-xl');
        if (sizes[size]) document.documentElement.classList.add(sizes[size]);
        $$('[data-textsize]').forEach((b) => b.classList.toggle('on', size > 0));
    };
    applySize();
    $$('[data-textsize]').forEach((b) => b.addEventListener('click', () => {
        size = (size + 1) % sizes.length;
        localStorage.setItem('ntk-size', size);
        applySize();
        dispatchEvent(new Event('resize'));
    }));

    /* ---------- reveal on scroll ---------- */
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    }), { rootMargin: '0px 0px -10% 0px' });
    $$('[data-reveal]').forEach((el) => io.observe(el));

    /* ---------- count-up numbers ---------- */
    const counter = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (!e.isIntersecting) return;
        const el = e.target, end = +el.dataset.count;
        counter.unobserve(el);
        if (reduced || !end) { el.textContent = end; return; }
        const t0 = performance.now(), dur = 1400;
        const tick = (t) => {
            const p = Math.min((t - t0) / dur, 1);
            el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }));
    $$('[data-count]').forEach((el) => counter.observe(el));

    /* ---------- full-screen video player ---------- */
    const modal = $('#video-modal');
    const openVideo = (id, title) => {
        if (!modal || !id) return;
        $('.frame', modal).innerHTML = `<iframe src="https://www.youtube-nocookie.com/embed/${encodeURIComponent(id)}?autoplay=1&rel=0&playsinline=1" title="${title || 'Video'}" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>`;
        $('.title', modal).textContent = title || '';
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
        $('.mclose', modal).focus();
    };
    const closeVideo = () => {
        if (!modal?.classList.contains('open')) return;
        modal.classList.remove('open');
        document.body.style.overflow = '';
        setTimeout(() => { $('.frame', modal).innerHTML = ''; }, 350);
    };
    document.addEventListener('click', (e) => {
        const t = e.target.closest('[data-video]');
        if (t) { e.preventDefault(); openVideo(t.dataset.video, t.dataset.title); }
    });
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeVideo(); });
    $('.mclose', modal || document)?.addEventListener('click', closeVideo);

    /* ---------- photo viewer ---------- */
    const lb = $('#lightbox');
    let items = [], idx = 0;
    const show = (i) => {
        idx = (i + items.length) % items.length;
        $('img', lb).src = items[idx].href;
        $('img', lb).alt = items[idx].dataset.caption || '';
        $('p', lb).textContent = items[idx].dataset.caption || '';
    };
    const closeLb = () => { lb?.classList.remove('open'); document.body.style.overflow = ''; };
    $$('[data-gallery]').forEach((g) => {
        const links = $$('[data-lightbox]', g);
        links.forEach((a, i) => a.addEventListener('click', (e) => {
            e.preventDefault();
            items = links; show(i);
            lb.classList.add('open');
            document.body.style.overflow = 'hidden';
        }));
    });
    if (lb) {
        $('.mclose', lb).addEventListener('click', closeLb);
        $('.prev', lb).addEventListener('click', () => show(idx - 1));
        $('.next', lb).addEventListener('click', () => show(idx + 1));
        lb.addEventListener('click', (e) => { if (e.target === lb) closeLb(); });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { closeVideo(); closeLb(); setNav(false); }
        if (lb?.classList.contains('open')) {
            if (e.key === 'ArrowLeft') show(idx - 1);
            if (e.key === 'ArrowRight') show(idx + 1);
        }
    });

    /* ---------- reel arrows ---------- */
    $$('[data-slide]').forEach((b) => b.addEventListener('click', () => {
        const rail = document.getElementById(b.dataset.slide);
        rail?.scrollBy({ left: (b.dataset.dir === 'prev' ? -1 : 1) * rail.clientWidth * 0.8, behavior: 'smooth' });
    }));

    /* ---------- listen: recorded audio, else the browser reads the text aloud ---------- */
    $$('[data-listen]').forEach((btn) => {
        const audio = document.getElementById(btn.dataset.audio || '');
        const label = $('.lbl', btn);
        const idle = label?.textContent;
        const setPlaying = (on) => {
            btn.classList.toggle('playing', on);
            if (label) label.textContent = on ? btn.dataset.stop : idle;
        };
        btn.addEventListener('click', () => {
            if (audio) {
                if (audio.paused) { audio.play(); setPlaying(true); audio.onended = () => setPlaying(false); }
                else { audio.pause(); setPlaying(false); }
                return;
            }
            const synth = window.speechSynthesis;
            if (!synth) { alert(btn.dataset.unsupported); return; }
            if (synth.speaking) { synth.cancel(); setPlaying(false); return; }
            const text = (document.getElementById(btn.dataset.listen)?.innerText || '').trim();
            const voices = synth.getVoices();
            const voice = voices.find((v) => v.lang.toLowerCase().startsWith(lang)) || null;
            // Short chunks: some browsers stop long speech after ~15 seconds.
            const parts = text.split(/(?<=[.!?।\n])\s+/).filter(Boolean);
            parts.forEach((part, i) => {
                const u = new SpeechSynthesisUtterance(part);
                u.lang = lang === 'ta' ? 'ta-IN' : 'en-IN';
                if (voice) u.voice = voice;
                u.rate = 0.95;
                if (i === parts.length - 1) u.onend = () => setPlaying(false);
                synth.speak(u);
            });
            setPlaying(true);
        });
    });
    window.speechSynthesis?.getVoices(); // warm up voice list

    /* ---------- share ---------- */
    $$('[data-share]').forEach((b) => b.addEventListener('click', async (e) => {
        if (navigator.share) {
            e.preventDefault();
            try { await navigator.share({ title: document.title, url: location.href }); } catch (_) {}
        }
    }));

    /* ---------- THE ROAD: a winding path that draws as you scroll ---------- */
    const road = $('.road');
    if (road) {
        const svg = $('.road-svg', road);
        const paths = $$('path', svg);
        const glow = $('.glow', svg);
        const traveller = $('.traveller', road);
        const stops = $$('.stop', road);
        let samples = [], total = 0;

        // Catmull-Rom spline through points → smooth cubic Béziers
        const spline = (pts) => {
            let d = `M${pts[0].x},${pts[0].y}`;
            for (let i = 0; i < pts.length - 1; i++) {
                const p0 = pts[i - 1] || pts[i], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2] || p2;
                const c1 = { x: p1.x + (p2.x - p0.x) / 6, y: p1.y + (p2.y - p0.y) / 6 };
                const c2 = { x: p2.x - (p3.x - p1.x) / 6, y: p2.y - (p3.y - p1.y) / 6 };
                d += ` C${c1.x},${c1.y} ${c2.x},${c2.y} ${p2.x},${p2.y}`;
            }
            return d;
        };

        const halo = $('.glow-halo', svg);
        const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
        let cur = null, raf = 0; // the traveller's position along the road (road y), eased toward the scroll

        const build = () => {
            // lock each stop's height so projecting its card never moves the page
            stops.forEach((s) => { s.classList.remove('spot'); s.style.height = ''; });
            road.classList.remove('has-spot');
            stops.forEach((s) => { s.style.height = s.offsetHeight + 'px'; });
            const box = road.getBoundingClientRect();
            const w = box.width, h = road.scrollHeight;
            svg.setAttribute('width', w); svg.setAttribute('height', h);
            const wide = innerWidth > 980;
            const sway = wide ? 64 : 8; // stays inside the middle column so the road never runs under a card
            const marks = stops.map((s) => {
                const r = $('.milestone', s).getBoundingClientRect();
                return { x: r.left - box.left + r.width / 2, y: r.top - box.top + r.height / 2 };
            });
            if (!marks.length) return;
            const pts = [{ x: marks[0].x, y: 0 }];
            marks.forEach((m, i) => {
                pts.push(m);
                const n = marks[i + 1];
                if (n) pts.push({ x: m.x + (i % 2 ? -sway : sway), y: (m.y + n.y) / 2 });
            });
            pts.push({ x: marks[marks.length - 1].x, y: h });
            const d = spline(pts);
            paths.forEach((p) => p.setAttribute('d', d));
            total = glow.getTotalLength();
            [glow, halo].forEach((p) => p && (p.style.strokeDasharray = total));
            // fine samples along the curve; positions between them are interpolated, so movement never steps
            samples = [];
            const N = Math.max(400, Math.round(total / 4));
            for (let i = 0; i <= N; i++) {
                const l = (total * i) / N, p = glow.getPointAtLength(l);
                samples.push({ l, x: p.x, y: p.y });
            }
            stops.forEach((s, i) => { s.dataset.y = marks[i].y; });
            cur = null; spot = null;
            update();
        };

        // the point on the road at height y: binary search, then interpolate between the two nearest samples
        const pointAt = (y) => {
            const last = samples.length - 1;
            if (y <= samples[0].y) return samples[0];
            if (y >= samples[last].y) return samples[last];
            let lo = 0, hi = last;
            while (hi - lo > 1) { const mid = (lo + hi) >> 1; if (samples[mid].y <= y) lo = mid; else hi = mid; }
            const a = samples[lo], b = samples[hi], t = b.y > a.y ? (y - a.y) / (b.y - a.y) : 0;
            return { l: a.l + (b.l - a.l) * t, x: a.x + (b.x - a.x) * t, y };
        };

        let spot = null;
        const draw = (y) => {
            const pt = pointAt(y);
            const off = total - pt.l;
            glow.style.strokeDashoffset = off;
            if (halo) halo.style.strokeDashoffset = off;
            traveller.style.transform = `translate3d(${pt.x}px, ${pt.y}px, 0)`;
            // Spotlight: from the moment the traveller reaches a stop until you scroll past that stop's box
            let next = null;
            stops.forEach((s) => {
                const sy = +s.dataset.y;
                s.classList.toggle('reached', pt.y >= sy - 4);
                s.classList.toggle('near', y + innerHeight * 0.5 >= sy);
                if (!next && y >= sy && y < s.offsetTop + s.offsetHeight) next = s;
            });
            if (next !== spot) {
                if (spot) spot.classList.remove('spot');
                spot = next;
                if (spot) {
                    spot.classList.add('spot');
                    // CSS keeps the projected card centred (sticky); it only needs the card's height
                    spot.style.setProperty('--ch', $('.card', spot).offsetHeight + 'px');
                }
                road.classList.toggle('has-spot', !!spot);
            }
        };

        const target = () => innerHeight * 0.55 - road.getBoundingClientRect().top; // reader's eye, in road coordinates
        const tick = () => {
            raf = 0;
            const t = target();
            if (cur === null || still) cur = t;
            else {
                const gap = t - cur;
                cur = Math.abs(gap) < 0.5 ? t : cur + gap * 0.16; // glide toward the scroll position
            }
            draw(cur);
            if (cur !== t) raf = requestAnimationFrame(tick);
        };
        const update = () => { if (samples.length && !raf) raf = requestAnimationFrame(tick); };

        addEventListener('scroll', update, { passive: true });
        addEventListener('resize', () => requestAnimationFrame(build));
        addEventListener('load', build);
        document.fonts?.ready.then(build);
        build();
    }
})();

/* profile menu in the header: close on outside click or Escape */
(() => {
    const m = document.querySelector('.me-menu');
    if (!m) return;
    document.addEventListener('click', e => { if (m.open && !m.contains(e.target)) m.open = false; });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && m.open) { m.open = false; m.querySelector('summary').focus(); } });
})();

/* home banner background video: plays muted in a loop; stays still for reduced motion or data saver, with a pause button */
(() => {
    const v = document.querySelector('[data-hero-video]'), btn = document.querySelector('[data-hv-toggle]');
    if (!v) return;
    const box = v.parentNode;
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches || (navigator.connection && navigator.connection.saveData);
    const set = (playing) => {
        if (!btn) return;
        btn.setAttribute('aria-pressed', playing ? 'false' : 'true');
        btn.setAttribute('aria-label', playing ? btn.dataset.on : btn.dataset.off);
    };
    const play = () => { const p = v.play(); if (p) p.then(() => set(true)).catch(() => set(false)); };
    v.addEventListener('playing', () => box.classList.add('ready'));
    v.addEventListener('loadeddata', () => box.classList.add('ready'));
    if (still) { v.preload = 'metadata'; set(false); } else { play(); }
    if (btn) btn.addEventListener('click', () => { if (v.paused) play(); else { v.pause(); set(false); } });
    // save battery: pause while the banner is off screen or the tab is hidden
    let mine = false;
    if ('IntersectionObserver' in window) new IntersectionObserver(([e]) => {
        if (!e.isIntersecting && !v.paused) { v.pause(); mine = true; }
        else if (e.isIntersecting && mine) { mine = false; v.play().catch(() => {}); }
    }).observe(box);
})();

/* hero video slider: auto-advance, arrows, dots, swipe; pauses on hover/focus and when the tab is hidden */
(() => {
    const el = document.querySelector('[data-hslider]');
    if (!el) return;
    const slides = [...el.querySelectorAll('.screen')], dots = [...el.querySelectorAll('[data-go]')];
    if (slides.length < 2) return;
    const bg = document.querySelector('.hero-bg'), watch = document.querySelector('[data-hero-watch]');
    const DUR = 6000, still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let i = 0, timer = null, paused = false;
    el.style.setProperty('--hdur', DUR + 'ms');
    const go = n => {
        i = (n + slides.length) % slides.length;
        slides.forEach((s, k) => { const on = k === i; s.classList.toggle('on', on); s.tabIndex = on ? 0 : -1; s.setAttribute('aria-hidden', on ? 'false' : 'true'); });
        dots.forEach((d, k) => { d.classList.remove('on'); if (k === i) { void d.offsetWidth; d.classList.add('on'); } });
        const s = slides[i];
        if (bg) bg.style.backgroundImage = `url('${s.dataset.thumb}')`;
        if (watch) { watch.dataset.video = s.dataset.video; watch.dataset.title = s.dataset.title; }
        restart();
    };
    const restart = () => { clearTimeout(timer); if (!paused && !still) timer = setTimeout(() => go(i + 1), DUR); };
    const pause = on => { paused = on; el.classList.toggle('paused', on); restart(); };
    el.querySelector('[data-prev]').addEventListener('click', () => go(i - 1));
    el.querySelector('[data-next]').addEventListener('click', () => go(i + 1));
    dots.forEach(d => d.addEventListener('click', () => go(+d.dataset.go)));
    el.addEventListener('mouseenter', () => pause(true));
    el.addEventListener('mouseleave', () => pause(false));
    el.addEventListener('focusin', () => pause(true));
    el.addEventListener('focusout', e => { if (!el.contains(e.relatedTarget)) pause(false); });
    document.addEventListener('visibilitychange', () => pause(document.hidden));
    let x0 = null;
    el.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
    el.addEventListener('touchend', e => { if (x0 === null) return; const dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) go(i + (dx < 0 ? 1 : -1)); x0 = null; });
    el.addEventListener('keydown', e => { if (e.key === 'ArrowRight') go(i + 1); if (e.key === 'ArrowLeft') go(i - 1); });
    restart();
})();

/* chip rows: scroll sideways with arrow buttons that show only when there is more to see */
(() => {
    const arrow = (dir) => `<svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="${dir === 'prev' ? 'M15 6l-6 6 6 6' : 'M9 6l6 6-6 6'}"/></svg>`;
    document.querySelectorAll('.chips').forEach((row) => {
        if (row.closest('.hs')) return;
        const wrap = document.createElement('div');
        wrap.className = 'hs';
        row.parentNode.insertBefore(wrap, row);
        wrap.appendChild(row);
        const mk = (dir, label) => { const b = document.createElement('button'); b.type = 'button'; b.className = 'hs-btn ' + dir; b.setAttribute('aria-label', label); b.innerHTML = arrow(dir); wrap.appendChild(b); return b; };
        const prev = mk('prev', 'Scroll left'), next = mk('next', 'Scroll right');
        const sync = () => {
            const max = row.scrollWidth - row.clientWidth;
            prev.hidden = row.scrollLeft <= 2;
            next.hidden = row.scrollLeft >= max - 2;
            wrap.classList.toggle('no-more', max <= 2);
            wrap.classList.toggle('at-start', prev.hidden);
            wrap.classList.toggle('at-end', next.hidden);
        };
        const step = () => Math.max(160, row.clientWidth * 0.7);
        prev.addEventListener('click', () => row.scrollBy({ left: -step(), behavior: 'smooth' }));
        next.addEventListener('click', () => row.scrollBy({ left: step(), behavior: 'smooth' }));
        row.addEventListener('scroll', sync, { passive: true });
        addEventListener('resize', sync);
        // bring the chosen chip into view
        const on = row.querySelector('.on');
        if (on) row.scrollLeft = Math.max(0, on.offsetLeft - row.clientWidth / 2 + on.offsetWidth / 2);
        sync();
    });
})();

/* filter bar: show / hide the extra filters */
document.querySelectorAll('[data-lf-toggle]').forEach((b) => b.addEventListener('click', () => {
    const more = b.closest('.lfilter').querySelector('.lf-more');
    more.hidden = !more.hidden;
    b.setAttribute('aria-expanded', String(!more.hidden));
}));
// A dropdown filter applies as soon as it is picked; a date range once both ends are set (or one is cleared).
document.querySelectorAll('.lfilter [data-lf-auto]').forEach((el) => el.addEventListener('change', () => el.form.requestSubmit()));
document.querySelectorAll('.lfilter .lf-dates').forEach((g) => g.addEventListener('change', () => {
    const [from, to] = g.querySelectorAll('input');
    if ((from.value && to.value) || (!from.value && !to.value)) g.closest('form').requestSubmit();
}));

// Download buttons: show the note for sites that do not allow downloads; "Getting the file…" while Facebook is asked.
document.querySelectorAll('[data-toggle-note]').forEach((b) => b.addEventListener('click', () => {
    const n = document.getElementById(b.dataset.toggleNote);
    if (n) n.hidden = !n.hidden;
}));
document.querySelectorAll('a[data-busy]').forEach((a) => a.addEventListener('click', () => {
    const t = a.innerHTML;
    a.classList.add('busy');
    a.lastChild.textContent = ' ' + a.dataset.busy;
    setTimeout(() => { a.innerHTML = t; a.classList.remove('busy'); }, 8000);
}));
