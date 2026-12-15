/**
 * Latar Vanta NET di halaman Cerita Brand: jaring titik dan garis berwarna logo ASD yang bereaksi
 * pada gerak kursor. Pustaka (three.js + Vanta, ±600 KB) hanya dimuat di halaman yang punya
 * [data-vanta-net], setelah animasi masuk selesai, supaya halaman lain tetap ringan.
 *
 * Tidak dijalankan pada "kurangi animasi": latarnya tetap gradasi statis dari CSS (.brand-net).
 */

/** Warna logo resmi ASD Production */
const LOGO = { red: 0xe70000, yellow: 0xd4c800, orange: 0xec9000, ink: 0x0a0a0a };

const START_DELAY = 1200;

export function initVantaNet(el) {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const touch = !window.matchMedia('(pointer: fine)').matches;
    let effect = null;

    const start = async () => {
        const [THREE, { default: NET }] = await Promise.all([
            import('three'),
            import('vanta/dist/vanta.net.min'),
        ]);

        effect = NET({
            el,
            THREE,
            mouseControls: !touch,
            touchControls: false,      // jangan berebut gerakan gulir di HP
            gyroControls: false,
            minHeight: 200,
            minWidth: 200,
            scale: 1,
            scaleMobile: 1,
            color: Number(el.dataset.netColor) || LOGO.red,
            backgroundColor: LOGO.ink,
            backgroundAlpha: 0,        // transparan: gradasi .brand-net di belakangnya tetap terlihat
            points: touch ? 7 : 11,    // lebih sedikit titik di HP = lebih hemat baterai
            maxDistance: touch ? 18 : 22,
            spacing: touch ? 18 : 16,
            showDots: true,
        });

        el.classList.add('is-on');
    };

    // Hemat tenaga: hentikan saat tab tidak terlihat, lanjutkan saat kembali.
    document.addEventListener('visibilitychange', () => {
        if (!effect?.renderer) return;
        if (document.hidden) {
            cancelAnimationFrame(effect.req);
        } else {
            cancelAnimationFrame(effect.req);
            effect.animationLoop();
        }
    });

    window.addEventListener('pagehide', () => effect?.destroy(), { once: true });

    setTimeout(() => start().catch(() => { /* gagal memuat: latar gradasi CSS tetap tampil */ }), START_DELAY);
}
