<?php

namespace App\Support;

/** Isi halaman Produk (DESIGN.md Lampiran B). System ERP sengaja tidak ada di sini, hanya di Karya. */
class Products
{
    private const PRODUCTS = [
        [
            'slug' => 'buku-ngaji-digital',
            'name' => 'Buku Ngaji Digital',
            'audience' => 'Untuk guru ngaji',
            'text' => 'Catat bacaan, hafalan, dan tajwid tiap santri setiap hari. Rekap mingguan dan bulanan tersusun sendiri.',
            'points' => ['Catat setoran per santri', 'Rekap dan grafik perkembangan', 'Daftar 114 surah Al-Qur\'an'],
            'image' => 'images/projects/buku-ngaji/catat-setoran.jpg',
            'alt' => 'Halaman Catat Setoran Buku Ngaji Digital',
        ],
        [
            'slug' => 'tpq-monitor',
            'name' => 'TPQ Monitor',
            'audience' => 'Untuk pengurus TPQ',
            'text' => 'Setoran hafalan, presensi, dan laporan santri per tahun ajaran dan semester dalam satu dasbor.',
            'points' => ['Setoran hafalan dan predikat', 'Presensi kegiatan', 'Laporan per periode'],
            'image' => 'images/projects/tpq-monitor/laporan.jpg',
            'alt' => 'Laporan periode di TPQ Monitor',
        ],
        [
            'slug' => 'belajaryuk-akademik',
            'name' => 'BelajarYuk!! Akademik',
            'audience' => 'Untuk siswa SD, SMP, dan SMA',
            'text' => 'Katalog kelas online lewat Zoom atau Google Meet, dengan harga yang tercantum dari awal.',
            'points' => ['Pilih kelas per jenjang', 'Jadwal dan tautan pertemuan', 'Rekaman di halaman Kelas Saya'],
            'image' => 'images/projects/belajaryuk-akademik/beranda.jpg',
            'alt' => 'Beranda BelajarYuk!! Akademik',
        ],
        [
            'slug' => 'toko-online',
            'name' => 'Toko Online',
            'audience' => 'Untuk butik dan usaha ritel',
            'text' => 'Katalog produk dengan pilihan warna dan ukuran, keranjang, dan pesan via WhatsApp. Contohnya Yarka Moslem Wear.',
            'points' => ['Katalog per kategori', 'Halaman produk lengkap', 'Keranjang dan WhatsApp'],
            'image' => 'images/projects/yarka/produk.jpg',
            'alt' => 'Halaman produk di toko online Yarka Moslem Wear',
        ],
    ];

    /** @return list<array<string, mixed>> */
    public static function all(): array
    {
        return array_map(fn (array $product) => $product + [
            'demo_url' => MockData::whatsappUrl(MockData::WHATSAPP, "Halo Kak Alif, saya ingin demo {$product['name']}."),
        ], self::PRODUCTS);
    }
}
