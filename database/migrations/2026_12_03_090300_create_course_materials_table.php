<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Materi kelas. file_path_private menunjuk ke disk "local" (storage/app/private), tidak pernah
 * ke folder publik; file hanya dikirim lewat CourseMaterialController dengan tautan bertanda tangan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_type', 10);           // PDF | Video
            $table->string('file_path_private');
            $table->boolean('is_downloadable')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['course_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_materials');
    }
};
