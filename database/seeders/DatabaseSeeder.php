<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Produksi: empat layanan asli + katalog kelas + karya website asli yang sudah tayang
     * (karya lain & peserta diisi lewat panel admin).
     * Lokal/testing: ditambah contoh karya fiktif dan akun peserta contoh untuk mencoba tampilan.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->call([ServiceSeeder::class, CourseSeeder::class, LiveWebsiteSeeder::class]);

            return;
        }

        $this->call([ServiceProjectSeeder::class, DemoPhotoSeeder::class, LiveWebsiteSeeder::class, DemoParticipantSeeder::class]);
    }
}
