/**
 * Formulir login peserta (Alpine.data('loginForm')). Server memvalidasi ulang.
 */
import { EMAIL, validatedForm } from './form-validation';

export default function loginForm({ old = {}, errors = {} }) {
    const rules = {
        email: (v) => !v.trim() ? 'Email wajib diisi.'
            : !EMAIL.test(v.trim()) ? 'Format email belum benar, contoh: nama@email.com.' : null,
        password: (v) => !v ? 'Password wajib diisi.'
            : v.length < 8 ? 'Password minimal 8 karakter.' : null,
    };

    return {
        ...validatedForm(rules, { errors, fields: { email: old.email ?? '', password: '' } }),
        showPassword: false,
    };
}
