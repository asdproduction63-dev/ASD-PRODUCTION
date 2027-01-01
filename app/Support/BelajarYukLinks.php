<?php

namespace App\Support;

/**
 * Situs Belajar Yuk!! yang sudah tayang. Tautan kelas di halaman /belajar-yuk menuju ke sini,
 * bukan ke halaman kelas di website ini.
 */
class BelajarYukLinks
{
    /** Kelas online SD, SMP, SMA: katalog, pendaftaran, pembayaran, Kelas Saya. */
    public const AKADEMIK = 'https://by-akademik.asdcorp.id/';

    /** Kelas agama: kelas private dan program mengaji, tahsin, tahfidz. */
    public const NGAJI = 'https://by-agama.asdcorp.id/';

    public const JADWAL_AKADEMIK = self::AKADEMIK.'#katalog';

    public const JADWAL_NGAJI = self::NGAJI.'jadwal';

    /** Kedua situs untuk ditampilkan: nama, penjelasan, tautan kelas dan jadwal, serta logo dan warna latar resminya. */
    public static function sites(): array
    {
        return [
            ['title' => "Agama & Al-Qur'an", 'text' => 'Mengaji, tahsin, tajwid, tahfidz, dan ilmu agama. Belajar online atau guru datang ke rumah.', 'url' => self::NGAJI, 'schedule_url' => self::JADWAL_NGAJI,
                'color' => '#12234a', 'logo' => ['src' => 'images/brand/belajaryuk-agama.png', 'width' => 720, 'height' => 172]],
            ['title' => 'Akademik', 'text' => 'Pelajaran sekolah untuk SD, SMP, dan SMA. Belajar online dalam kelompok.', 'url' => self::AKADEMIK, 'schedule_url' => self::JADWAL_AKADEMIK,
                'color' => '#4338ca', 'logo' => ['src' => 'images/brand/belajaryuk-akademik.png', 'width' => 480, 'height' => 131]],
        ];
    }

    /** Kategori kelas (kunci MockCourses::CATEGORIES) → situs tujuannya. */
    public static function forCategory(string $category): string
    {
        return $category === 'agama_quran' ? self::NGAJI : self::AKADEMIK;
    }
}
