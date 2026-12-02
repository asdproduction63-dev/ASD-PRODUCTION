<?php

namespace App\Support;

use App\Models\Project;

/**
 * Bentuk data satu karya untuk komponen x-project-card (satu tempat, dipakai semua halaman).
 * Hanya field yang aman untuk publik — tidak pernah path gambar asli.
 */
class ProjectCard
{
    public static function from(Project $project): array
    {
        return [
            'title' => $project->title,
            'slug' => $project->slug,
            'client_name' => $project->client_name,
            'year' => $project->year,
            'summary' => $project->summary,
            'cover_image_path' => $project->cover_image_path,
            'is_featured' => $project->is_featured,
            'url' => route('projects.show', $project),
            // Warna gambar placeholder yang stabil per karya, selama belum ada foto.
            'hue' => self::hue($project->slug),
        ];
    }

    public static function hue(string $seed): int
    {
        return crc32($seed) % 55;
    }
}
