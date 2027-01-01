/**
 * Animasi situs ASD Production.
 *
 * - Reveal: elemen konten muncul halus saat masuk layar (sekali saja).
 *   Target dipilih dengan selector yang SAMA seperti di CSS (lihat REVEAL_SELECTOR di app.css),
 *   sehingga elemen sudah tersembunyi sejak render pertama tanpa kedipan.
 *
 * Dimatikan bila pengguna memilih "kurangi animasi" (prefers-reduced-motion).
 */

const REVEAL_SELECTOR = [
    'main :is(h1, h2):not(nav *)',
    'main :is(h1, h2) + p:not(nav *)',
    // Hanya grid tata letak (punya gap-*), bukan "grid place-items-center" untuk memusatkan ikon.
    // Kolom grid yang memuat judul tidak ikut dianimasikan, supaya judulnya tidak beranimasi dobel.
    'main .grid[class*="gap-"] > *:not(nav *):not(:has(h1, h2))',
    'main [data-reveal]',
].join(', ');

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

export function initMotion() {
    initReveal();
}
