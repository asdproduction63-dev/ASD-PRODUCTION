<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Gambar galeri karya beserta versi proteksinya (PRD §6, tabel project_images).
 * original_private_path disimpan di disk privat dan tidak pernah dikirim ke publik.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('original_private_path');
            $table->string('public_watermark_path');
            $table->string('thumbnail_path');
            $table->string('alt_text', 180);
            $table->integer('sort_order')->default(0);
            $table->timestamp('created_at')->nullable();

            $table->index(['project_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_images');
    }
};
