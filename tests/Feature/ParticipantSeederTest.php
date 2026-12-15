<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Enrollment;
use App\Models\User;
use App\Support\MockCourses;
use App\Support\MockParticipant;
use Database\Seeders\CourseSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoParticipantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class ParticipantSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_seeder_loads_catalog_and_keeps_admin_edits(): void
    {
        $this->seed(CourseSeeder::class);
        $this->assertSame(count(MockCourses::all()), Course::count());

        Course::where('slug', 'matematika-smp')->update(['price' => 175000]);
        $this->seed(CourseSeeder::class);

        $this->assertSame(count(MockCourses::all()), Course::count());
        $this->assertSame(175000, Course::where('slug', 'matematika-smp')->value('price'));
        $this->assertSame(['Aljabar dan persamaan linear', 'Geometri dan bangun ruang', 'Statistika dasar', 'Pembahasan soal ujian'], Course::where('slug', 'matematika-smp')->first()->topics);
    }

    public function test_demo_participant_seeder_creates_account_enrollments_and_materials(): void
    {
        $this->seed(DemoParticipantSeeder::class);
        $this->seed(DemoParticipantSeeder::class); // diulang: tidak menggandakan

        $user = User::where('email', MockParticipant::participant()['email'])->sole();
        $this->assertTrue($user->isStudent());
        $this->assertTrue(Hash::check(MockParticipant::DEMO_PASSWORD, $user->password));
        $this->assertNotNull($user->email_verified_at);

        $this->assertSame(3, Enrollment::count());
        $this->assertSame(['ipa-smp', 'matematika-smp'], $user->enrollments()->grantingAccess()->with('course')->get()->pluck('course.slug')->sort()->values()->all());

        $this->assertSame(6, CourseMaterial::count());
        $first = Course::where('slug', 'matematika-smp')->first()->materials->first();
        $this->assertSame('Aljabar: bentuk dan operasi', $first->title);
        $this->assertSame('materi/matematika-smp/1.pdf', $first->file_path_private);
    }

    public function test_demo_participant_seeder_refuses_production(): void
    {
        $this->app['env'] = 'production';

        $this->expectException(RuntimeException::class);
        $this->app->make(DemoParticipantSeeder::class)->run();
    }

    public function test_production_database_seeder_has_catalog_but_no_demo_account(): void
    {
        $this->app['env'] = 'production';
        // Langsung lewat kelasnya: db:seed di produksi meminta konfirmasi interaktif.
        $this->app->make(DatabaseSeeder::class)->setContainer($this->app)->__invoke();

        $this->assertSame(count(MockCourses::all()), Course::count());
        $this->assertSame(0, User::count());
        $this->assertSame(0, Enrollment::count());
    }

    public function test_local_database_seeder_includes_demo_participant(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertTrue(User::where('email', MockParticipant::participant()['email'])->exists());
    }
}
