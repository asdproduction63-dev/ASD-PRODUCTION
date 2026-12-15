<?php

namespace App\Support;

/**
 * Pilihan pada formulir pengajuan kelas private ke rumah (Belajar Yuk!!).
 * Kolom pengajuan mengikuti tabel private_class_requests di PRD.
 */
class PrivateClass
{
    public const OTHER_SUBJECT = 'Lainnya';

    public const SUBJECTS = [
        ['value' => 'Mengaji & Tahsin', 'icon' => 'book'],
        ['value' => 'Hafalan Al-Qur\'an', 'icon' => 'book'],
        ['value' => 'Matematika', 'icon' => 'pen'],
        ['value' => 'IPA', 'icon' => 'pen'],
        ['value' => 'Bahasa Inggris', 'icon' => 'chat'],
        ['value' => self::OTHER_SUBJECT, 'icon' => 'grid'],
    ];

    public const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public const TIMES = [
        'Pagi (08.00–11.00)',
        'Siang (11.00–15.00)',
        'Sore (15.00–18.00)',
        'Malam (18.30–21.00)',
    ];

    /** Templat jalur cepat: orang tua langsung mengisi data di chat WhatsApp tanpa formulir. */
    public const QUICK_TEMPLATE = "Halo Kak Alif, saya ingin mengajukan kelas private Belajar Yuk!! ke rumah.\nNama siswa: \nJenjang: \nMata pelajaran: \nWilayah: \nAlamat: \nPreferensi jadwal: ";

    /** @return list<string> */
    public static function subjectValues(): array
    {
        return array_column(self::SUBJECTS, 'value');
    }

    /** "Senin, Rabu · Sore (15.00–18.00)" untuk kolom preferred_schedule. */
    public static function schedule(array $days, string $time): string
    {
        $ordered = array_values(array_intersect(self::DAYS, $days));

        return implode(', ', $ordered).' · '.$time;
    }
}
