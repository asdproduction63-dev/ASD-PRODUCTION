<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\CourseMaterial;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<CourseMaterial> */
class CourseMaterialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => fake()->sentence(4),
            'description' => null,
            'file_type' => 'PDF',
            'file_path_private' => 'materi/'.Str::uuid().'.pdf',
            'is_downloadable' => true,
            'sort_order' => 0,
        ];
    }

    public function video(): static
    {
        return $this->state(fn () => ['file_type' => 'Video', 'file_path_private' => 'materi/'.Str::uuid().'.mp4', 'is_downloadable' => false]);
    }
}
