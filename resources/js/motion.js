/**
 * Animasi situs ASD Production.
 *
 * - Reveal: elemen konten muncul halus saat masuk layar (sekali saja).
 *   Target dipilih dengan selector yang SAMA seperti di CSS (lihat REVEAL_SELECTOR di app.css),
 *   sehingga elemen sudah tersembunyi sejak render pertama tanpa kedipan.
 * - Spotlight: cahaya merah–kuning yang mengikuti kursor (halaman Cerita Brand).
 * - Tilt: elemen [data-tilt] miring lembut ke arah kursor.
 *
 * Semua dimatikan bila pengguna memilih "kurangi animasi" (prefers-reduced-motion).
 */

const REVEAL_SELECTOR = [
    'main :is(h1, h2):not(nav *)',
    'main :is(h1, h2) + p:not(nav *)',
    // Hanya grid tata letak (punya gap-*), bukan "grid place-items-center" untuk memusatkan ikon.
    // Kolom grid yang memuat judul tidak ikut dianimasikan, supaya judulnya tidak beranimasi dobel.
    'main .grid[class*="gap-"] > *:not(nav *):not(:has(h1, h2))',
    'main [data-reveal]',
].join(', ');

const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const lerp = (a, b, t) => a + (b - a) * t;

export function initReveal() {
    const root = document.documentElement;
    if (!root.classList.contains('js-motion')) return;

    const items = [...document.querySelectorAll(REVEAL_SELECTOR)].filter((el) => !el.closest('[data-no-reveal]'));

    // Jeda bertahap untuk anak-anak grid: kartu muncul berurutan, maksimal ~0,4 detik.
    items.forEach((el) => {
        if (el.parentElement?.matches('.grid[class*="gap-"]')) {
            const index = [...el.parentElement.children].indexOf(el);
            el.style.setProperty('--reveal-delay', `${Math.min(index, 6) * 70}ms`);
        }
    });

    const finish = (el) => {
        el.classList.add('is-revealed');
        // Setelah animasi masuk selesai, kembalikan transisi bawaan elemen (mis. efek hover).
        const done = () => el.classList.add('reveal-done');
        el.addEventListener('transitionend', done, { once: true });
        setTimeout(done, 1600);
    };

    if (!('IntersectionObserver' in window)) {
        items.forEach(finish);
    } else {
        const observer = new IntersectionObserver(
            (entries) => entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    finish(entry.target);
                    observer.unobserve(entry.target);
                }
            }),
            { rootMargin: '0px 0px -8% 0px', threshold: 0.12 },
        );
        items.forEach((el) => observer.observe(el));
    }

    root.classList.add('motion-ready');
}

/**
 * Cahaya sorot yang mengikuti kursor. Bila kursor diam > 2,5 detik, atau perangkat sentuh,
 * cahaya bergerak sendiri perlahan dengan lintasan melengkung.
 */
export function initSpotlight(el) {
    const w = () => window.innerWidth;
    const h = () => window.innerHeight;

    let target = { x: w() * 0.5, y: h() * 0.35 };
    const main = { ...target };   // cahaya merah, cepat mengikuti
    const trail = { ...target };  // cahaya kuning, tertinggal → kesan dua warna yang mengalir
    let lastMove = 0;
    const started = performance.now();

    const red = el.querySelector('.spot-red');
    const amber = el.querySelector('.spot-amber');
    const dots = el.querySelector('.spot-dots');
    const move = (node, p) => { if (node) node.style.transform = `translate3d(${p.x.toFixed(1)}px, ${p.y.toFixed(1)}px, 0)`; };

    const render = () => {
        move(red, main);
        move(dots, main);
        move(amber, trail);
        // Geser pola titik berlawanan arah supaya titik-titiknya tetap diam terhadap layar
        // (yang bergerak hanya "jendela" cahayanya).
        if (dots) dots.style.backgroundPosition = `${(240 - main.x).toFixed(1)}px ${(240 - main.y).toFixed(1)}px`;
    };

    if (prefersReducedMotion()) {
        render(); // cahaya diam di tengah atas, tanpa gerakan
        el.classList.add('is-on');
        return;
    }

    window.addEventListener('pointermove', (e) => {
        if (e.pointerType !== 'mouse') return;
        target = { x: e.clientX, y: e.clientY };
        lastMove = performance.now();
        el.classList.add('is-active');
    }, { passive: true });

    document.addEventListener('pointerleave', () => { lastMove = 0; });

    const tick = (now) => {
        if (now - lastMove > 2500) {
            // Lintasan Lissajous yang lambat dan tenang
            const t = (now - started) / 1000;
            target = {
                x: w() * (0.5 + 0.32 * Math.sin(t * 0.23)),
                y: h() * (0.45 + 0.28 * Math.sin(t * 0.31 + 1.2)),
            };
        }
        main.x = lerp(main.x, target.x, 0.12);
        main.y = lerp(main.y, target.y, 0.12);
        trail.x = lerp(trail.x, target.x, 0.045);
        trail.y = lerp(trail.y, target.y, 0.045);

        render();
        requestAnimationFrame(tick);
    };

    // Mulai setelah animasi masuk layar pertama selesai, supaya keduanya tidak berebut tenaga
    // perangkat; cahayanya lalu muncul perlahan (lihat .brand-spotlight.is-on di app.css).
    render();
    setTimeout(() => {
        el.classList.add('is-on');
        requestAnimationFrame(tick);
    }, START_DELAY);
}

/** Jeda sebelum efek kursor/miring berjalan: durasi animasi masuk (0,9 dtk) + sedikit jeda. */
const START_DELAY = 1200;

/** Miring 3D lembut ke arah kursor (maks. ±10°) untuk elemen [data-tilt]. */
export function initTilt(el) {
    if (prefersReducedMotion() || !window.matchMedia('(pointer: fine)').matches) return;

    const max = Number(el.dataset.tilt) || 10;
    const current = { x: 0, y: 0 };
    let target = { x: 0, y: 0 };

    window.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        const dx = (e.clientX - (r.left + r.width / 2)) / window.innerWidth;
        const dy = (e.clientY - (r.top + r.height / 2)) / window.innerHeight;
        target = { x: Math.max(-1, Math.min(1, dx * 2)), y: Math.max(-1, Math.min(1, dy * 2)) };
    }, { passive: true });

    // Loop hanya berjalan selama logo masih bergerak menuju posisi kursor; berhenti saat sudah diam.
    let running = false;
    const tick = () => {
        current.x = lerp(current.x, target.x, 0.08);
        current.y = lerp(current.y, target.y, 0.08);
        el.style.transform = `perspective(900px) rotateY(${(current.x * max).toFixed(2)}deg) rotateX(${(-current.y * max).toFixed(2)}deg)`;
        if (Math.abs(current.x - target.x) + Math.abs(current.y - target.y) > 0.001) {
            requestAnimationFrame(tick);
        } else {
            running = false;
        }
    };
    const wake = () => {
        if (!running) {
            running = true;
            requestAnimationFrame(tick);
        }
    };

    setTimeout(() => {
        window.addEventListener('pointermove', wake, { passive: true });
        wake();
    }, START_DELAY);
}

export function initMotion() {
    initReveal();
    document.querySelectorAll('[data-spotlight]').forEach(initSpotlight);
    document.querySelectorAll('[data-tilt]').forEach(initTilt);
}
