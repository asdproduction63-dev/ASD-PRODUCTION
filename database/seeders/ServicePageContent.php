<?php

namespace Database\Seeders;

/**
 * Isi awal kolom services.page_content per layanan: label singkat (tags), "cocok untuk" (audience),
 * hasil yang diterima (deliverables), jalur layanan (paths), langkah proses kerja (process), dan FAQ.
 * Kunci yang tidak diisi memakai bawaan dari App\Models\Service::pageContent().
 */
class ServicePageContent
{
    public static function for(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    private static function all(): array
    {
        return [
            'belajar-yuk' => [
                'tags' => ['Kelas online', 'Private ke rumah'],
                'paths' => [
                    [
                        'key' => 'online',
                        'title' => 'Kelas Online / Kelompok',
                        'icon' => 'book',
                        'text' => 'Belajar bersama dari rumah lewat kelas online dengan jadwal tetap. Pilih kelas lalu daftar; materi bisa dibuka lewat akun peserta.',
                        'groups' => [
                            ['label' => "Agama & Al-Qur'an", 'items' => ['Mengaji', 'Tahsin', 'Hafalan Juz 30']],
                            ['label' => 'Akademik', 'items' => ['Matematika', 'IPA', 'Bahasa Inggris']],
                        ],
                        'points' => ['Jadwal kelas tetap', 'Materi bisa dibuka lewat akun peserta', 'Biaya lebih hemat'],
                        'whatsapp' => 'Halo Kak Alif, saya ingin tahu jadwal kelas online Belajar Yuk!!.',
                    ],
                    [
                        'key' => 'private',
                        'title' => 'Kelas Private ke Rumah',
                        'icon' => 'home',
                        'text' => 'Guru datang langsung ke rumah siswa. Mata pelajaran, jadwal, dan materi menyesuaikan kebutuhan siswa.',
                        'groups' => [
                            ['label' => 'Jenjang', 'items' => ['Anak', 'SD', 'SMP', 'SMA', 'Dewasa']],
                            ['label' => 'Mata pelajaran', 'items' => ["Agama & Al-Qur'an", 'Matematika', 'IPA', 'Bahasa Inggris']],
                        ],
                        'points' => ['Satu guru untuk satu siswa', 'Jadwal disepakati bersama', 'Pilih wilayah & mata pelajaran'],
                        'note' => 'Jangkauan wilayah menyesuaikan ketersediaan guru. Konfirmasi lewat WhatsApp.',
                        'whatsapp' => "Halo Kak Alif, saya ingin mengajukan kelas private Belajar Yuk!! ke rumah.\nNama siswa: \nJenjang: \nMata pelajaran: \nWilayah: \nPreferensi jadwal: ",
                    ],
                ],
                'deliverables' => ['Guru yang sesuai mata pelajaran & jenjang', 'Laporan perkembangan belajar berkala', 'Materi pendukung di area peserta'],
                'audience' => ['Anak usia SD–SMP', 'Remaja & dewasa yang ingin memperbaiki bacaan Al-Qur\'an', 'Orang tua yang mencari guru datang ke rumah', 'Siswa yang butuh pendampingan PR & ujian'],
                'process' => [
                    ['title' => 'Pilih jalur', 'text' => 'Kelas online/kelompok, atau kelas private dengan guru datang ke rumah.'],
                    ['title' => 'Isi data', 'text' => 'Mata pelajaran, jenjang, wilayah, dan preferensi jadwal belajar.'],
                    ['title' => 'Konfirmasi via WhatsApp', 'text' => 'Admin memastikan guru, jadwal, dan biaya bersama Anda.'],
                    ['title' => 'Mulai belajar', 'text' => 'Sesi berjalan; materi pendukung bisa dibuka lewat akun peserta.'],
                ],
                'faqs' => [
                    ['q' => 'Wilayah mana saja yang bisa didatangi guru?', 'a' => 'Tanyakan lewat WhatsApp. Jangkauan menyesuaikan ketersediaan guru di sekitar rumah Anda.'],
                    ['q' => 'Apakah ada kelas untuk dewasa?', 'a' => 'Ada. Kelas tahsin dan hafalan tersedia untuk remaja dan dewasa.'],
                ],
            ],
            'desain-grafis' => [
                'tags' => ['Branding', 'Cetak & digital'],
                'deliverables' => ['File siap cetak (PDF) & siap unggah (PNG)', 'File vektor yang bisa diperbesar tanpa pecah', 'Panduan singkat pemakaian logo & warna'],
                'audience' => ['UMKM yang baru membangun brand', 'Masjid, sekolah, dan komunitas', 'Usaha yang ingin rebranding', 'Pemilik akun media sosial bisnis'],
                'process' => [
                    ['title' => 'Brief', 'text' => 'Kita bahas karakter brand, target pelanggan, dan referensi yang Anda suka.'],
                    ['title' => 'Konsep', 'text' => 'Saya ajukan beberapa arah desain beserta alasannya.'],
                    ['title' => 'Revisi', 'text' => 'Konsep terpilih disempurnakan sesuai masukan Anda.'],
                    ['title' => 'File final', 'text' => 'Anda menerima file siap cetak dan siap unggah, lengkap dengan panduan pemakaian.'],
                ],
                'faqs' => [
                    ['q' => 'Berapa kali revisi?', 'a' => 'Jumlah revisi disepakati di awal dan tertulis di penawaran.'],
                    ['q' => 'Format file apa yang saya terima?', 'a' => 'Umumnya PNG, PDF, dan file vektor (SVG/AI) sesuai kebutuhan.'],
                ],
            ],
            'pembuatan-website' => [
                'tags' => ['Responsif', 'Bisa dikelola sendiri'],
                'deliverables' => ['Website responsif di HP, tablet, dan desktop', 'Panel admin untuk memperbarui konten', 'SEO dasar & tautan WhatsApp', 'Panduan penggunaan'],
                'audience' => ['Usaha yang butuh profil online', 'Sekolah dan lembaga', 'Profesional yang ingin portofolio', 'Kampanye promosi dengan landing page'],
                'process' => [
                    ['title' => 'Kebutuhan', 'text' => 'Kita tentukan halaman, fitur, dan konten yang dibutuhkan.'],
                    ['title' => 'Desain', 'text' => 'Tampilan dirancang dulu supaya Anda bisa melihat hasilnya sebelum dibangun.'],
                    ['title' => 'Pembangunan', 'text' => 'Website dibangun, diuji di HP dan desktop, lalu diisi konten.'],
                    ['title' => 'Online', 'text' => 'Website dipasang di domain Anda, plus panduan memperbarui konten sendiri.'],
                ],
                'faqs' => [
                    ['q' => 'Apakah saya bisa mengubah isi website sendiri?', 'a' => 'Bisa. Website dilengkapi panel admin sederhana untuk memperbarui konten.'],
                    ['q' => 'Domain dan hosting sudah termasuk?', 'a' => 'Bisa dibantu sekalian; rinciannya ada di penawaran.'],
                ],
            ],
            'fotografi' => [
                'tags' => ['Studio', 'Lokasi'],
                'deliverables' => ['Foto terpilih yang sudah diedit', 'Resolusi penuh untuk cetak & versi ringan untuk web', 'Tautan unduhan yang mudah dibagikan'],
                'audience' => ['Toko online & katalog produk', 'Acara sekolah, kantor, dan keluarga', 'Sesi potret pribadi atau keluarga', 'Brand yang butuh konten foto rutin'],
                'process' => [
                    ['title' => 'Rencana sesi', 'text' => 'Kita sepakati konsep, lokasi, waktu, dan daftar foto yang dibutuhkan.'],
                    ['title' => 'Pemotretan', 'text' => 'Sesi foto di studio atau lokasi pilihan Anda.'],
                    ['title' => 'Seleksi & edit', 'text' => 'Foto terbaik dipilih lalu diolah dengan karakter warna yang konsisten.'],
                    ['title' => 'Pengiriman', 'text' => 'Foto final dikirim lewat tautan unduhan dalam resolusi penuh.'],
                ],
                'faqs' => [
                    ['q' => 'Berapa lama foto selesai diedit?', 'a' => 'Biasanya beberapa hari kerja, tergantung jumlah foto.'],
                    ['q' => 'Bisa foto di luar kota?', 'a' => 'Bisa, dengan tambahan biaya perjalanan yang disepakati di awal.'],
                ],
            ],
        ];
    }
}
