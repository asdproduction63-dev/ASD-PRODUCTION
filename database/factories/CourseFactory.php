<?php

namespace Database\Factories;

use App\Models\Course;
use App\Support\MockCourses;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Course> */
class CourseFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'slug' => Str::slug($title),
            'title' => Str::title($title),
            'category' => fake()->randomElement(Course::categories()),
            'subject' => 'Matematika',
            'level' => fake()->randomElement(MockCourses::LEVELS),
            'description' => fake()->sentence(12),
            'topics' => [fake()->sentence(3), fake()->sentence(3)],
            'schedule_note' => 'Sabtu, 09.00 WIB',
            'price' => 150000,
            'session_duration_minutes' => 60,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
