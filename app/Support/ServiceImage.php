<?php

namespace App\Support;

/**
 * Gambar layanan untuk kartu (CARD) dan halaman layanan (PAGE), dengan kunci slug.
 * Gambar contoh membawa keterangannya sendiri. Layanan baru tanpa gambar tetap tampil, hanya tanpa gambar.
 */
class ServiceImage
{
    private const CARD = [
        'pembuatan-website' => ['src' => 'images/projects/yarka/beranda.jpg', 'alt' => 'Website Yarka', 'notice' => null],
        'desain-grafis' => ['src' => 'images/projects/desain-contoh/bangunan-2.jpg', 'alt' => 'Contoh identitas toko bangunan', 'notice' => WorkHighlights::DESIGN_SAMPLE],
        'fotografi' => ['src' => 'images/projects/fotografi-ai/batik-1.jpg', 'alt' => 'Contoh foto produk batik', 'notice' => WorkHighlights::AI_SAMPLE],
        'belajar-yuk' => ['src' => 'images/projects/belajaryuk-akademik/beranda.jpg', 'alt' => 'Halaman BelajarYuk Akademik', 'notice' => null],
    ];

    private const PAGE = [
        'pembuatan-website' => ['src' => 'images/projects/yarka/katalog.jpg', 'alt' => 'Katalog Yarka', 'notice' => 'Contoh: Butik Online Yarka'],
        'desain-grafis' => ['src' => 'images/projects/desain-contoh/kopi-2.jpg', 'alt' => 'Contoh kemasan kedai kopi', 'notice' => WorkHighlights::DESIGN_SAMPLE],
        'fotografi' => ['src' => 'images/projects/fotografi-ai/batik-2.jpg', 'alt' => 'Contoh foto kemeja batik', 'notice' => WorkHighlights::AI_SAMPLE],
        'belajar-yuk' => ['src' => 'images/projects/belajaryuk-akademik/beranda.jpg', 'alt' => 'Halaman BelajarYuk Akademik', 'notice' => 'Contoh: BelajarYuk!! Akademik'],
    ];

    /** @return array{src: string, alt: string, notice: ?string}|null */
    public static function card(string $slug): ?array
    {
        return self::CARD[$slug] ?? null;
    }

    /** @return array{src: string, alt: string, notice: ?string}|null */
    public static function page(string $slug): ?array
    {
        return self::PAGE[$slug] ?? null;
    }
}
