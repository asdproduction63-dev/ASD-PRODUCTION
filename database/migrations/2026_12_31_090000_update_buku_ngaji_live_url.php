<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Buku Ngaji Digital pindah ke domain sendiri. Alamat yang sudah diubah manual tidak ditimpa. */
return new class extends Migration
{
    private const SLUG = 'buku-ngaji-digital-belajar-yuk';

    private const OLD = 'https://belajaryuk-kdba.vercel.app/';

    private const NEW = 'https://by-digital.asdcorp.id/';

    public function up(): void
    {
        DB::table('projects')->where('slug', self::SLUG)->where('live_url', self::OLD)->update(['live_url' => self::NEW]);
    }

    public function down(): void
    {
        DB::table('projects')->where('slug', self::SLUG)->where('live_url', self::NEW)->update(['live_url' => self::OLD]);
    }
};
