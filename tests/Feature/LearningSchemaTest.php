<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LearningSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_tables_have_expected_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['role', 'phone']));
        $this->assertTrue(Schema::hasColumns('courses', ['slug', 'title', 'category', 'subject', 'level', 'description', 'topics', 'schedule_note', 'price', 'session_duration_minutes', 'is_active', 'sort_order']));
        $this->assertTrue(Schema::hasColumns('enrollments', ['user_id', 'course_id', 'status', 'enrolled_at', 'expired_at', 'notes']));
        $this->assertTrue(Schema::hasColumns('course_materials', ['course_id', 'title', 'description', 'file_type', 'file_path_private', 'is_downloadable', 'sort_order']));
    }

    public function test_new_users_are_students_and_role_is_not_mass_assignable(): void
    {
        $user = User::create(['name' => 'Uji', 'email' => 'uji@example.com', 'password' => 'rahasia-123', 'role' => 'admin']);

        $this->assertTrue($user->isStudent());
        $this->assertSame('student', $user->fresh()->role);
        $this->assertTrue(User::factory()->admin()->create()->isAdmin());
    }

    public function test_relations_between_students_courses_and_materials(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();
        CourseMaterial::factory()->for($course)->create(['title' => 'Kedua', 'sort_order' => 2]);
        CourseMaterial::factory()->for($course)->create(['title' => 'Pertama', 'sort_order' => 1]);
        Enrollment::factory()->for($user)->for($course)->create();

        $this->assertSame(['Pertama', 'Kedua'], $course->materials->pluck('title')->all());
        $this->assertTrue($user->courses->first()->is($course));
        $this->assertSame('active', $user->courses->first()->pivot->status);
        $this->assertTrue($course->students->first()->is($user));
    }

    public function test_user_cannot_be_enrolled_twice_in_same_course(): void
    {
        $enrollment = Enrollment::factory()->create();

        $this->expectException(QueryException::class);
        Enrollment::factory()->create(['user_id' => $enrollment->user_id, 'course_id' => $enrollment->course_id]);
    }

    public function test_access_requires_active_status_and_unexpired_date(): void
    {
        $active = Enrollment::factory()->create();
        $unlimited = Enrollment::factory()->create(['expired_at' => null]);
        $expired = Enrollment::factory()->expired()->create();
        $lapsed = Enrollment::factory()->create(['status' => 'active', 'expired_at' => now()->subDay()]);

        $this->assertTrue($active->grantsAccess());
        $this->assertTrue($unlimited->grantsAccess());
        $this->assertFalse($expired->grantsAccess());
        $this->assertFalse($lapsed->grantsAccess());
        $this->assertEqualsCanonicalizing([$active->id, $unlimited->id], Enrollment::grantingAccess()->pluck('id')->all());
    }

    public function test_private_file_path_never_serialized(): void
    {
        $material = CourseMaterial::factory()->create();

        $this->assertArrayNotHasKey('file_path_private', $material->toArray());
        $this->assertStringNotContainsString('materi/', $material->toJson());
    }

    public function test_deleting_course_or_user_cascades(): void
    {
        $enrollment = Enrollment::factory()->create();
        CourseMaterial::factory()->for($enrollment->course)->create();

        $enrollment->course->delete();
        $this->assertDatabaseCount('enrollments', 0);
        $this->assertDatabaseCount('course_materials', 0);

        $other = Enrollment::factory()->create();
        $other->user->delete();
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_active_scope_and_slug_route_key(): void
    {
        Course::factory()->create(['slug' => 'aktif']);
        Course::factory()->inactive()->create();

        $this->assertSame(['aktif'], Course::active()->pluck('slug')->all());
        $this->assertSame('slug', (new Course)->getRouteKeyName());
    }
}
