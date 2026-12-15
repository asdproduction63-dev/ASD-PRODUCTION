import Alpine from 'alpinejs';
import { initMotion } from './motion';
import contactForm from './contact-form';
import registrationForm from './registration-form';
import privateClassForm from './private-class-form';
import loginForm from './login-form';

window.Alpine = Alpine;
Alpine.data('contactForm', contactForm);
Alpine.data('registrationForm', registrationForm);
Alpine.data('privateClassForm', privateClassForm);
Alpine.data('loginForm', loginForm);
Alpine.start();

// Animasi dijalankan setelah Alpine merender (x-show, x-for, dll.) supaya target reveal sudah lengkap.
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMotion);
} else {
    initMotion();
}
