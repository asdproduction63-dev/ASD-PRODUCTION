<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProjectImage>
 */
class ProjectImageFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->uuid();

        return [
            'project_id' => Project::factory(),
            'original_private_path' => "projects/originals/{$name}.jpg",
            'public_watermark_path' => "projects/watermarked/{$name}.jpg",
            'thumbnail_path' => "projects/thumbnails/{$name}.jpg",
            'alt_text' => $this->faker->sentence(5),
            'sort_order' => $this->faker->numberBetween(0, 10),
        ];
    }
}
