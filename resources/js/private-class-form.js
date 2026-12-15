/**
 * Formulir pengajuan kelas private ke rumah (Alpine.data('privateClassForm')).
 * Aturannya mencerminkan App\Http\Requests\PrivateClassRequest.
 */
import { EMAIL, PHONE, validatedForm } from './form-validation';

export default function privateClassForm({ limits, options, old = {}, errors = {} }) {
    const name = (label) => (v) => !v.trim() ? `${label} wajib diisi.`
        : v.trim().length < 2 ? `${label} minimal 2 huruf.`
        : v.length > limits.name ? `Isian ini maksimal ${limits.name} karakter.` : null;

    const rules = {
        subject: (v) => !options.subjects.includes(v) ? 'Pilih mata pelajaran.' : null,
        subject_other: (v, f) => f.subject === options.other && !v.trim() ? 'Tuliskan mata pelajaran yang diinginkan.' : null,
        level: (v) => !options.levels.includes(v) ? 'Pilih jenjang siswa.' : null,
        region: (v) => !v.trim() ? 'Wilayah wajib diisi, misalnya kecamatan dan kota.'
            : v.trim().length < 3 ? 'Tuliskan wilayah lebih lengkap, misalnya kecamatan dan kota.' : null,
        student_name: name('Nama siswa'),
        home_address: (v) => !v.trim() ? 'Alamat rumah wajib diisi untuk kunjungan guru.'
            : v.trim().length < limits.address_min ? 'Tuliskan alamat lebih lengkap: jalan, nomor rumah, RT/RW.'
            : v.length > limits.address_max ? `Isian ini maksimal ${limits.address_max} karakter.` : null,
        requester_name: name('Nama pemohon'),
        whatsapp: (v) => !v.trim() ? 'Nomor WhatsApp wajib diisi untuk tindak lanjut.'
            : !PHONE.test(v.trim()) ? 'Nomor WhatsApp hanya boleh berisi angka, spasi, +, atau -, minimal 8 digit.' : null,
        email: (v) => v.trim() && !EMAIL.test(v.trim()) ? 'Format email belum benar, contoh: nama@email.com.' : null,
        preferred_days: (v) => !v.length ? 'Pilih minimal satu hari belajar.' : null,
        preferred_time: (v) => !options.times.includes(v) ? 'Pilih waktu belajar.' : null,
        notes: (v) => v.length > limits.notes ? `Isian ini maksimal ${limits.notes} karakter.` : null,
    };

    return {
        ...validatedForm(rules, {
            errors,
            fields: {
                subject: old.subject ?? '',
                subject_other: old.subject_other ?? '',
                level: old.level ?? '',
                region: old.region ?? '',
                student_name: old.student_name ?? '',
                home_address: old.home_address ?? '',
                requester_name: old.requester_name ?? '',
                whatsapp: old.whatsapp ?? '',
                email: old.email ?? '',
                preferred_days: old.preferred_days ?? [],
                preferred_time: old.preferred_time ?? '',
                notes: old.notes ?? '',
            },
        }),
        options,
    };
}
