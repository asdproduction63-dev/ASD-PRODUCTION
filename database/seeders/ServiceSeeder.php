<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Empat layanan utama ASD Production — aman untuk produksi dan aman dijalankan berulang.
 *
 * Layanan yang belum ada dibuat lengkap. Layanan yang sudah ada TIDAK ditimpa: hanya kolom
 * yang masih kosong (null) yang diisi, supaya teks yang sudah diubah admin tetap utuh.
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::services() as $order => $row) {
            $attributes = $row + [
                'page_content' => ServicePageContent::for($row['slug']),
                'sort_order' => $order + 1,
                'is_active' => true,
            ];

            $service = Service::firstOrNew(['slug' => $row['slug']]);

            foreach ($attributes as $key => $value) {
                if (! $service->exists || $service->getAttribute($key) === null) {
                    $service->setAttribute($key, $value);
                }
            }

            $service->save();
        }
    }

    /** @return list<array{slug: string, name: string, short_description: string, description: string, highlights: list<string>}> */
    public static function services(): array
    {
        return [
            [
                'slug' => 'belajar-yuk',
                'name' => 'Belajar Yuk!!',
                'short_description' => "Kelas agama & Al-Qur'an serta akademik — online atau guru datang ke rumah.",
                'description' => "Belajar Yuk!! adalah layanan belajar dari ASD Production dengan dua jalur. Kelas online/kelompok untuk materi agama & Al-Qur'an (mengaji, tahsin, hafalan) dan akademik (matematika, IPA, bahasa Inggris). Kelas private di mana guru datang langsung ke rumah siswa, dengan jadwal dan materi yang disepakati bersama.",
                'highlights' => ['Tahsin & hafalan', 'Matematika, IPA, B. Inggris', 'Kelas private ke rumah'],
            ],
            [
                'slug' => 'desain-grafis',
                'name' => 'Desain Grafis',
                'short_description' => 'Logo, identitas brand, dan materi promosi yang tegas dan mudah diingat.',
                'description' => 'Membangun identitas visual yang kuat: logo, palet warna, tipografi, hingga materi promosi cetak dan digital. Setiap desain dimulai dari memahami karakter brand agar hasilnya tegas, konsisten, dan mudah diingat.',
                'highlights' => ['Logo & brand identity', 'Konten media sosial', 'Poster & kemasan'],
            ],
            [
                'slug' => 'pembuatan-website',
                'name' => 'Pembuatan Website',
                'short_description' => 'Website profil, portofolio, dan landing page yang cepat dan responsif.',
                'description' => 'Website yang cepat, rapi di HP maupun desktop, dan mudah diperbarui sendiri. Cocok untuk profil usaha, sekolah, komunitas, portofolio, atau landing page promosi yang terhubung langsung ke WhatsApp.',
                'highlights' => ['Company profile', 'Landing page', 'Website sekolah & komunitas'],
            ],
            [
                'slug' => 'fotografi',
                'name' => 'Fotografi',
                'short_description' => 'Foto produk, acara, dan potret dengan karakter yang kuat.',
                'description' => 'Fotografi produk untuk katalog dan toko online, dokumentasi acara, serta sesi potret pribadi maupun keluarga. Hasil foto diolah dengan karakter warna yang konsisten dan siap dipakai untuk promosi.',
                'highlights' => ['Foto produk', 'Dokumentasi acara', 'Potret & keluarga'],
            ],
        ];
    }
}
