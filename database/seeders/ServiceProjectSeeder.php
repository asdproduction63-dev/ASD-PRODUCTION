<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Data DEMO untuk lokal/testing: empat layanan (lewat ServiceSeeder) + 14 contoh karya fiktif.
 * Tidak dijalankan di produksi (lihat DatabaseSeeder). Aman dijalankan berulang: karya dicocokkan
 * lewat slug, jadi karya lain yang dibuat admin tidak tersentuh.
 */
class ServiceProjectSeeder extends Seeder
{
    public function run(): void
    {
        $this->callSilent(ServiceSeeder::class);
        $serviceIds = Service::pluck('id', 'slug');

        foreach ($this->projects() as $row) {
            $serviceSlug = $row['service'];
            unset($row['service']);

            Project::updateOrCreate(
                ['slug' => $row['slug']],
                $row + ['service_id' => $serviceIds[$serviceSlug]],
            );
        }
    }

    private function projects(): array
    {
        $p = fn (string $service, string $title, string $slug, int $year, string $summary, ?string $client = null, bool $featured = true, string $status = Project::STATUS_PUBLISHED) => [
            'service' => $service, 'title' => $title, 'slug' => $slug, 'client_name' => $client, 'year' => $year,
            'summary' => $summary, 'is_featured' => $featured, 'status' => $status,
        ];

        return [
            $p('desain-grafis', 'Identitas Kedai Kopi Nusantara', 'identitas-kedai-kopi-nusantara', 2025, 'Logo, palet warna, dan kemasan untuk kedai kopi lokal.', 'Kedai Kopi Nusantara'),
            $p('desain-grafis', 'Kampanye Ramadan Masjid Al-Ikhlas', 'kampanye-ramadan-al-ikhlas', 2025, 'Seri poster dan konten Instagram selama Ramadan.', 'Masjid Al-Ikhlas'),
            $p('desain-grafis', 'Rebranding Toko Bangunan Jaya', 'rebranding-toko-jaya', 2024, 'Logo baru, papan nama, dan seragam karyawan.', 'Toko Bangunan Jaya'),
            $p('desain-grafis', 'Undangan Pernikahan Minimalis', 'undangan-pernikahan-minimalis', 2023, 'Desain undangan cetak dan digital.', featured: false),
            $p('pembuatan-website', 'Website Sekolah Tahfidz Cahaya', 'website-sekolah-tahfidz-cahaya', 2025, 'Profil sekolah dengan info pendaftaran dan galeri kegiatan.', 'Sekolah Tahfidz Cahaya'),
            $p('pembuatan-website', 'Landing Page Katering Bunda', 'landing-page-katering-bunda', 2024, 'Halaman menu dan pemesanan cepat lewat WhatsApp.', 'Katering Bunda'),
            $p('pembuatan-website', 'Portofolio Arsitek Rumah Tumbuh', 'portofolio-rumah-tumbuh', 2024, 'Portofolio proyek dengan galeri foto besar.', 'Studio Rumah Tumbuh'),
            $p('pembuatan-website', 'Toko Online Kerajinan Rotan', 'toko-online-rotan', 2026, 'Masih dikerjakan — belum tampil ke publik.', status: Project::STATUS_DRAFT),
            $p('fotografi', 'Wisuda Angkatan 2025', 'wisuda-angkatan-2025', 2025, 'Dokumentasi acara dan sesi potret wisudawan.'),
            $p('fotografi', 'Katalog Produk Batik Lestari', 'katalog-batik-lestari', 2025, 'Foto produk studio untuk katalog daring.', 'Batik Lestari'),
            $p('fotografi', 'Potret Keluarga di Sore Hari', 'potret-keluarga-sore', 2024, 'Sesi foto keluarga outdoor dengan cahaya alami.'),
            $p('belajar-yuk', 'Kelas Tahsin Dewasa', 'kelas-tahsin-dewasa', 2025, "Kelas online memperbaiki bacaan Al-Qur'an, 8 pertemuan."),
            $p('belajar-yuk', 'Matematika SMP Private', 'matematika-smp-private', 2025, 'Guru datang ke rumah, materi menyesuaikan kurikulum sekolah.'),
            $p('belajar-yuk', 'Hafalan Juz 30 Anak', 'hafalan-juz-30-anak', 2024, 'Kelas kelompok online untuk anak usia 7–12 tahun.'),
        ];
    }
}
