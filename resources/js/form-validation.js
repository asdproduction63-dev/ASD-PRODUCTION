/**
 * Dasar validasi formulir di browser, dipakai bersama oleh formulir kontak & pendaftaran kelas.
 * Server (Form Request Laravel) selalu memvalidasi ulang; ini hanya agar pengunjung langsung tahu.
 *
 * Isian divalidasi saat ditinggalkan (blur) dan saat dikirim. Bila ada kesalahan, pengiriman
 * dibatalkan dan kursor dipindah ke isian pertama yang salah.
 */
export const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
export const PHONE = /^\+?[0-9\s\-().]{8,30}$/;

/**
 * @param {Record<string, (value: any, fields: object) => string|null>} rules  pesan error, atau null bila valid
 *        (argumen kedua = semua isian, untuk aturan yang bergantung pada isian lain)
 * @param {{ fields: Record<string, string>, errors?: Record<string, string> }} state
 */
export function validatedForm(rules, { fields, errors = {} }) {
    return {
        fields,
        // Pesan error dari server (bila halaman dimuat ulang setelah validasi gagal)
        errors: { ...errors },
        sending: false,

        validate(field) {
            const error = rules[field] ? rules[field](this.fields[field] ?? '', this.fields) : null;
            if (error) {
                this.errors[field] = error;
            } else {
                delete this.errors[field];
            }
            return !error;
        },

        /** Hapus pesan error begitu isian diperbaiki (tanpa menunggu blur). */
        revalidate(field) {
            if (this.errors[field]) this.validate(field);
        },

        submit(event) {
            const invalid = Object.keys(this.fields).filter((field) => !this.validate(field));
            if (invalid.length) {
                event.preventDefault();
                // Termasuk isian array seperti preferred_days[]
                this.$nextTick(() => this.$root.querySelector(`[name="${invalid[0]}"], [name="${invalid[0]}[]"]`)?.focus());
                return;
            }
            this.sending = true; // biarkan formulir terkirim ke server
        },
    };
}
