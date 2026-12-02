<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Karya portofolio, selalu milik satu layanan (PRD §6, tabel projects).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            // restrict: layanan yang masih punya karya tidak bisa dihapus, supaya karya tidak ikut hilang.
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->string('title', 180);
            $table->string('slug', 180)->unique();
            $table->string('client_name', 150)->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->text('summary');
            $table->longText('description')->nullable();
            // Selalu path gambar versi publik (watermark/thumbnail), bukan gambar asli.
            $table->string('cover_image_path')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamps();

            // Untuk query "karya pilihan yang sudah terbit per layanan" di halaman utama.
            $table->index(['service_id', 'status', 'is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
