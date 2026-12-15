<?php

namespace App\Support;

/**
 * Situs Belajar Yuk!! yang sudah tayang. Tautan kelas di halaman /belajar-yuk menuju ke sini,
 * bukan ke halaman kelas di website ini.
 */
class BelajarYukLinks
{
    /** Kelas online SD, SMP, SMA: katalog, pendaftaran, pembayaran, Kelas Saya. */
    public const AKADEMIK = 'https://belajaryukakademik.vercel.app/';

    /** Buku ngaji digital: kelas private dan program mengaji, tahsin, tahfidz. */
    public const NGAJI = 'https://belajaryuk-kdba.vercel.app/';

    /** Kategori kelas (kunci MockCourses::CATEGORIES) → situs tujuannya. */
    public static function forCategory(string $category): string
    {
        return $category === 'agama_quran' ? self::NGAJI : self::AKADEMIK;
    }
}
