<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Enrollment> */
class EnrollmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'status' => 'active',
            'enrolled_at' => now()->subWeek(),
            'expired_at' => now()->addMonths(2),
        ];
    }

    public function expired(): static
    {
        return $this->state(['status' => 'expired', 'enrolled_at' => now()->subMonths(4), 'expired_at' => now()->subMonth()]);
    }
}
