<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Produksi: hanya empat layanan asli (karya diisi lewat panel admin).
     * Lokal/testing: layanan + contoh karya fiktif untuk mencoba tampilan.
     */
    public function run(): void
    {
        $this->call(app()->isProduction() ? ServiceSeeder::class : ServiceProjectSeeder::class);
    }
}
