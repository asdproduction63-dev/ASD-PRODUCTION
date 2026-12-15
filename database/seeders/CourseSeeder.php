<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Support\MockCourses;
use Illuminate\Database\Seeder;

/**
 * Katalog kelas Belajar Yuk!! dari App\Support\MockCourses. Aman untuk produksi dan aman diulang:
 * kelas baru dibuat lengkap, kelas yang sudah ada hanya diisi kolom yang masih kosong (null),
 * supaya perubahan admin (harga, jadwal, deskripsi) tidak tertimpa.
 */
class CourseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (MockCourses::all() as $order => $row) {
            $attributes = $row + ['sort_order' => $order + 1, 'is_active' => true];
            $course = Course::firstOrNew(['slug' => $row['slug']]);

            foreach ($attributes as $key => $value) {
                if (! $course->exists || $course->getAttribute($key) === null) {
                    $course->setAttribute($key, $value);
                }
            }

            $course->save();
        }
    }
}
