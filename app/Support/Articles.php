<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Artikel blog (DESIGN.md Lampiran C). Selama belum ada tabelnya, artikel ditulis di sini.
 *
 * MENERBITKAN ARTIKEL: isi 'date' dengan tanggal terbit, misalnya '2027-01-15'. Artikel tanpa tanggal
 * hanya tampil di laptop. Di server artikel itu tidak bisa dibuka, dan selama belum ada satu pun
 * artikel terbit, menu Blog juga tidak muncul.
 */
class Articles
{
    private const ARTICLES = [
        [
            'slug' => 'yang-perlu-disiapkan-sebelum-membuat-website',
            'date' => null,
            'category' => 'Website',
            'title' => '5 hal yang perlu disiapkan sebelum membuat website',
            'summary' => 'Bahan yang lengkap dari awal membuat pengerjaan lebih cepat dan hasilnya lebih tepat.',
            'image' => 'images/projects/yarka/beranda.jpg',
            'alt' => 'Beranda situs Yarka Moslem Wear sebagai contoh website',
            'intro' => 'Website sering tertunda karena bahannya belum siap, padahal desainnya sudah selesai. Lima hal ini sebaiknya ada sebelum pengerjaan dimulai.',
            'sections' => [
                ['1. Tujuan utama website', 'Tentukan satu hal yang paling ingin dilakukan pengunjung: menghubungi lewat WhatsApp, membeli, atau mendaftar. Tujuan ini menentukan susunan halaman dan letak tombol.'],
                ['2. Daftar halaman', 'Mulai dari yang penting: beranda, tentang, layanan atau produk, dan kontak. Halaman lain bisa ditambah setelah website berjalan.'],
                ['3. Teks dan data usaha', 'Siapkan nama usaha, penjelasan singkat, daftar layanan, alamat, dan nomor yang aktif. Tulis dengan bahasa yang biasa Anda pakai saat menjelaskan ke pelanggan.'],
                ['4. Logo dan foto', 'Kirim berkas logo ukuran asli, bukan tangkapan layar. Untuk foto, pilih yang terang dan tajam. Beberapa foto asli usaha Anda lebih meyakinkan daripada banyak foto umum.'],
                ['5. Contoh yang Anda suka', 'Kumpulkan dua atau tiga website yang tampilannya cocok, lalu catat bagian mana yang Anda suka. Catatan itu mempercepat kesepakatan soal gaya.'],
            ],
            'closing' => ['Sudah siap, atau masih bingung?', 'Kirim apa yang sudah ada. Sisanya bisa dibahas bersama.'],
        ],
    ];

    /** Baru judul dan ringkasan, isinya belum ditulis: tampil tanpa tautan. */
    private const UPCOMING = [
        ['Desain Grafis', 'Kapan usaha kecil perlu logo baru?', 'Tanda-tanda logo lama mulai menghambat, dan cara menggantinya dengan aman.', 'images/projects/desain-contoh/bangunan-1.jpg', WorkHighlights::DESIGN_SAMPLE],
        ['Fotografi', 'Foto produk rapi dengan cahaya jendela', 'Cara sederhana mendapat foto katalog yang bersih dari rumah.', 'images/projects/fotografi-ai/batik-1.jpg', WorkHighlights::AI_SAMPLE],
        ['Belajar Yuk!!', 'Membiasakan anak mengaji setiap hari', 'Jadwal pendek dan catatan kecil yang membantu anak tetap semangat.', 'images/projects/buku-ngaji/catat-setoran.jpg', null],
        ['Website', 'Landing page atau company profile?', 'Perbedaan keduanya, dan mana yang cocok untuk kebutuhan Anda.', 'images/projects/yarka/katalog.jpg', null],
        ['Belajar Yuk!!', 'Kelas online atau guru datang ke rumah?', 'Pertimbangan untuk orang tua sebelum memilih jalur belajar.', 'images/projects/belajaryuk-akademik/beranda.jpg', null],
    ];

    /** @return list<array<string, mixed>> artikel yang boleh dibaca, terbaru lebih dulu */
    public static function visible(): array
    {
        return collect(self::ARTICLES)
            ->filter(fn (array $a) => $a['date'] !== null || ! app()->isProduction())
            ->sortByDesc('date')
            ->map(fn (array $a) => $a + [
                'url' => route('blog.show', $a['slug']),
                'date_label' => $a['date'] === null
                    ? 'Tanggal terbit belum diisi'
                    : Carbon::parse($a['date'])->locale('id')->translatedFormat('j F Y'),
            ])
            ->values()->all();
    }

    /** @return array<string, mixed>|null */
    public static function find(string $slug): ?array
    {
        return collect(self::visible())->firstWhere('slug', $slug);
    }

    /** @return list<array{category: string, title: string, summary: string, image: string, notice: ?string}> */
    public static function upcoming(): array
    {
        return array_map(fn (array $a) => array_combine(['category', 'title', 'summary', 'image', 'notice'], $a), self::UPCOMING);
    }
}
