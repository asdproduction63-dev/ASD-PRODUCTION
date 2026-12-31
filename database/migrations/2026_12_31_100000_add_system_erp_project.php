<?php

use Database\Seeders\LiveWebsiteSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Tambahkan karya System ERP ke server yang sudah berjalan. Database baru mengisinya lewat seeder. */
return new class extends Migration
{
    private const SLUG = 'system-erp';

    public function up(): void
    {
        $ready = DB::table('services')->where('slug', 'pembuatan-website')->exists();
        if (! $ready || DB::table('projects')->where('slug', self::SLUG)->exists()) {
            return;
        }

        (new LiveWebsiteSeeder)->addWebsite(self::SLUG);
    }

    public function down(): void
    {
        DB::table('projects')->where('slug', self::SLUG)->delete();
    }
};
