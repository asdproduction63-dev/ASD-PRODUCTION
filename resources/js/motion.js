import { initVantaNet } from './vanta-net';
/**
 * Animasi situs ASD Production.
 *
 * - Reveal: elemen konten muncul halus saat masuk layar (sekali saja).
 *   Target dipilih dengan selector yang SAMA seperti di CSS (lihat REVEAL_SELECTOR di app.css),
 *   sehingga elemen sudah tersembunyi sejak render pertama tanpa kedipan.
 * - Vanta NET: jaring titik-garis warna logo yang bereaksi pada kursor (latar halaman Cerita Brand; lihat vanta-net.js).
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

    const start = () => {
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
    };

    // Saat loader pembuka tampil, tahan animasi masuk sampai tirai terangkat agar tidak terlewat.
    if (root.classList.contains('has-loader') && !document.querySelector('.intro-loader.is-leaving')) document.addEventListener('intro:done', start, { once: true });
    else start();

    root.classList.add('motion-ready');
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
    document.querySelectorAll('[data-vanta-net]').forEach(initVantaNet);
    document.querySelectorAll('[data-tilt]').forEach(initTilt);
}
