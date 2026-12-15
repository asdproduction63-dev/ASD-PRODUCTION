<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Enrollment;
use App\Models\User;
use App\Support\MockParticipant;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Akun peserta CONTOH (Raka Pratama) beserta kelas dan materinya, untuk mencoba area belajar.
 * Data dari App\Support\MockParticipant. Menolak berjalan di produksi: akun dengan password
 * yang tertulis di kode tidak boleh ada di server sungguhan. Aman diulang (tidak menggandakan).
 */
class DemoParticipantSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('DemoParticipantSeeder tidak boleh dijalankan di produksi.');
        }

        $this->call(CourseSeeder::class);

        $profile = MockParticipant::participant();
        $user = User::firstOrNew(['email' => $profile['email']]);
        $user->fill(['name' => $profile['name'], 'password' => MockParticipant::DEMO_PASSWORD]);
        $user->role = 'student';
        $user->email_verified_at ??= now();
        $user->save();

        foreach (MockParticipant::enrollments() as $row) {
            $course = Course::where('slug', $row['course'])->firstOrFail();

            Enrollment::updateOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                ['status' => $row['status'], 'enrolled_at' => $row['enrolled_at'], 'expired_at' => $row['expired_at']],
            );

            foreach (MockParticipant::materials($row['course']) as $order => $material) {
                CourseMaterial::updateOrCreate(
                    ['course_id' => $course->id, 'title' => $material['title']],
                    [
                        'description' => $material['description'],
                        'file_type' => $material['file_type'],
                        'file_path_private' => MockParticipant::privatePath($row['course'], $material['id']),
                        'is_downloadable' => $material['is_downloadable'],
                        'sort_order' => $order + 1,
                    ],
                );
            }
        }
    }
}
