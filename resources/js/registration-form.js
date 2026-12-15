/**
 * Formulir pendaftaran kelas Belajar Yuk!! (Alpine.data('registrationForm')).
 * Aturannya mencerminkan App\Http\Requests\CourseRegistrationRequest.
 */
import { EMAIL, PHONE, validatedForm } from './form-validation';

export default function registrationForm({ limits, levels, old = {}, errors = {} }) {
    const rules = {
        student_name: (v) => !v.trim() ? 'Nama peserta wajib diisi.'
            : v.trim().length < 2 ? 'Nama peserta minimal 2 huruf.'
            : v.length > limits.name ? `Nama maksimal ${limits.name} karakter.` : null,
        guardian_name: (v) => v.length > limits.name ? `Nama maksimal ${limits.name} karakter.` : null,
        email: (v) => !v.trim() ? 'Email wajib diisi, untuk akun peserta setelah terdaftar.'
            : !EMAIL.test(v.trim()) ? 'Format email belum benar, contoh: nama@email.com.'
            : v.length > limits.email ? `Email maksimal ${limits.email} karakter.` : null,
        phone: (v) => !v.trim() ? 'Nomor WhatsApp wajib diisi untuk konfirmasi jadwal.'
            : !PHONE.test(v.trim()) ? 'Nomor WhatsApp hanya boleh berisi angka, spasi, +, atau -, minimal 8 digit.' : null,
        level: (v) => !levels.includes(v) ? 'Pilih jenjang peserta.' : null,
        notes: (v) => v.length > limits.notes ? `Catatan maksimal ${limits.notes} karakter.` : null,
    };

    return {
        ...validatedForm(rules, {
            errors,
            fields: {
                student_name: old.student_name ?? '',
                guardian_name: old.guardian_name ?? '',
                email: old.email ?? '',
                phone: old.phone ?? '',
                level: old.level ?? '',
                notes: old.notes ?? '',
            },
        }),
    };
}
