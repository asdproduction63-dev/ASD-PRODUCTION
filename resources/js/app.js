import Alpine from 'alpinejs';
import { initMotion } from './motion';

window.Alpine = Alpine;
Alpine.start();

// Animasi dijalankan setelah Alpine merender (x-show, x-for, dll.) supaya target reveal sudah lengkap.
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMotion);
} else {
    initMotion();
}
