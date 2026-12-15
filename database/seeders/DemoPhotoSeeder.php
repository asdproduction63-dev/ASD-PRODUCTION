<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Database\Seeder;

/**
 * Gambar CONTOH untuk karya fotografi & desain grafis fiktif dari ServiceProjectSeeder, supaya
 * tampilan lokal tidak berisi placeholder. Foto = buatan AI; desain = mockup vektor yang dirender
 * (logo & teks tajam). Bukan karya asli: hanya untuk lokal/testing,
 * tidak dijalankan di produksi (lihat DatabaseSeeder). Ganti dengan foto asli lewat panel admin.
 */
class DemoPhotoSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->photos() as $slug => $photos) {
            $project = Project::where('slug', $slug)->first();
            if (! $project) {
                continue;
            }

            $project->update(['cover_image_path' => $photos[0][0]]);

            foreach ($photos as $i => [$path, $alt]) {
                ProjectImage::updateOrCreate(
                    ['project_id' => $project->id, 'public_watermark_path' => $path],
                    ['original_private_path' => $path, 'thumbnail_path' => $path, 'alt_text' => $alt, 'sort_order' => $i],
                );
            }

            $project->images()->whereNotIn('public_watermark_path', array_column($photos, 0))->delete();
        }
    }

    private function photos(): array
    {
        $dir = 'images/projects/fotografi-ai';
        $des = 'images/projects/desain-contoh';

        return [
            'identitas-kedai-kopi-nusantara' => [
                ["$des/kopi-1.jpg", 'Logo emblem Kedai Kopi Nusantara dan palet warna (desain contoh)'],
                ["$des/kopi-2.jpg", 'Logo Kedai Kopi Nusantara pada cup, kemasan biji kopi, dan kartu nama (desain contoh)'],
                ["$des/kopi-3.jpg", 'Variasi warna logo dan tipografi Kedai Kopi Nusantara (desain contoh)'],
            ],
            'kampanye-ramadan-al-ikhlas' => [
                ["$des/ramadan-1.jpg", 'Poster utama Marhaban ya Ramadan Masjid Al-Ikhlas (desain contoh)'],
                ["$des/ramadan-2.jpg", 'Seri enam konten Instagram Ramadan Masjid Al-Ikhlas (desain contoh)'],
                ["$des/ramadan-3.jpg", 'Tiga story Instagram Ramadan pada layar ponsel (desain contoh)'],
            ],
            'rebranding-toko-jaya' => [
                ["$des/bangunan-1.jpg", 'Logo baru Toko Bangunan Jaya dan palet warna (desain contoh)'],
                ["$des/bangunan-2.jpg", 'Papan nama Toko Bangunan Jaya di fasad toko (desain contoh)'],
                ["$des/bangunan-3.jpg", 'Seragam polo, topi, dan kartu nama Toko Bangunan Jaya (desain contoh)'],
            ],
            'undangan-pernikahan-minimalis' => [
                ["$des/undangan-1.jpg", 'Undangan pernikahan cetak minimalis dengan hiasan daun (desain contoh)'],
                ["$des/undangan-2.jpg", 'Set undangan: kartu, amplop bersegel lilin, dan kartu RSVP (desain contoh)'],
                ["$des/undangan-3.jpg", 'Undangan pernikahan digital pada layar ponsel (desain contoh)'],
            ],
            'wisuda-angkatan-2025' => [
                ["$dir/wisuda-1.jpg", 'Wisudawan bertoga melempar topi di halaman kampus (gambar contoh AI)'],
                ["$dir/wisuda-3.jpg", 'Suasana aula wisuda dengan barisan wisudawan (gambar contoh AI)'],
            ],
            'katalog-batik-lestari' => [
                ["$dir/batik-1.jpg", 'Tumpukan kain batik terlipat, foto produk katalog (gambar contoh AI)'],
                ["$dir/batik-2.jpg", 'Kemeja batik di gantungan kayu dengan latar putih studio (gambar contoh AI)'],
                ["$dir/batik-3.jpg", 'Detail motif batik tulis warna indigo dan sogan (gambar contoh AI)'],
            ],
            'potret-keluarga-sore' => [
                ["$dir/keluarga-1.jpg", 'Siluet keluarga berjalan bergandengan di pantai saat matahari terbenam (gambar contoh AI)'],
                ["$dir/keluarga-2.jpg", 'Keluarga piknik di taman saat golden hour (gambar contoh AI)'],
                ["$dir/keluarga-3.jpg", 'Orang tua dan anak bergandengan di pematang sawah sore hari (gambar contoh AI)'],
            ],
        ];
    }
}
