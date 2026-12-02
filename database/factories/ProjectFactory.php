<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $title = Str::title($this->faker->unique()->words(3, true));

        return [
            'service_id' => Service::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'client_name' => $this->faker->optional()->company(),
            'year' => $this->faker->numberBetween(2020, 2026),
            'summary' => $this->faker->sentence(10),
            'description' => $this->faker->paragraphs(3, true),
            'cover_image_path' => null,
            'is_featured' => false,
            'status' => Project::STATUS_PUBLISHED,
        ];
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }

    public function draft(): static
    {
        return $this->state(['status' => Project::STATUS_DRAFT]);
    }
}
