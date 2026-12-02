<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Konten halaman detail layanan yang tidak cukup ditampung kolom PRD:
 * tags, audience, deliverables, paths (jalur layanan), process, faqs.
 * Disimpan sebagai satu JSON supaya bisa diubah admin tanpa tabel tambahan.
 * Bentuk datanya dijaga oleh App\Models\Service::pageContent().
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->json('page_content')->nullable()->after('highlights');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('page_content');
        });
    }
};
