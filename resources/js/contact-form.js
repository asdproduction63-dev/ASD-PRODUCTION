/**
 * Formulir kontak (Alpine.data('contactForm')).
 * Aturannya mencerminkan App\Http\Requests\ContactRequest.
 */
import { EMAIL, PHONE, validatedForm } from './form-validation';

export default function contactForm({ limits, old = {}, errors = {} }) {
    const rules = {
        name: (v) => !v.trim() ? 'Nama wajib diisi.'
            : v.trim().length < 2 ? 'Nama minimal 2 huruf.'
            : v.length > limits.name ? `Nama maksimal ${limits.name} karakter.` : null,
        email: (v) => !v.trim() ? 'Email wajib diisi supaya saya bisa membalas.'
            : !EMAIL.test(v.trim()) ? 'Format email belum benar, contoh: nama@email.com.'
            : v.length > limits.email ? `Email maksimal ${limits.email} karakter.` : null,
        phone: (v) => v.trim() && !PHONE.test(v.trim())
            ? 'Nomor WhatsApp hanya boleh berisi angka, spasi, +, atau -, minimal 8 digit.' : null,
        service: () => null,
        message: (v) => !v.trim() ? 'Pesan wajib diisi.'
            : v.trim().length < limits.message_min ? `Ceritakan sedikit lebih banyak, minimal ${limits.message_min} karakter.`
            : v.length > limits.message_max ? `Pesan maksimal ${limits.message_max} karakter.` : null,
    };

    return {
        ...validatedForm(rules, {
            errors,
            fields: {
                name: old.name ?? '',
                email: old.email ?? '',
                phone: old.phone ?? '',
                service: old.service ?? '',
                message: old.message ?? '',
            },
        }),
        limits,

        get messageLength() {
            return this.fields.message.length;
        },
    };
}
