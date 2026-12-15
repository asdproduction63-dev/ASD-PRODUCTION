<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Kelas online Belajar Yuk!! (kolom mengikuti App\Support\MockCourses). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category', 30);           // agama_quran | akademik
            $table->string('subject', 60);
            $table->string('level', 20);              // Anak | SD | SMP | SMA | Dewasa
            $table->text('description');
            $table->json('topics')->nullable();
            $table->string('schedule_note')->nullable();
            $table->unsignedInteger('price')->nullable(); // rupiah per bulan; 0 = gratis; null = tanya admin
            $table->unsignedSmallInteger('session_duration_minutes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'category', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
