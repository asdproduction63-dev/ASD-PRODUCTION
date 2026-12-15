<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Support\MockData;
use App\Support\ProjectCard;
use App\Support\ProjectNavigation;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /** GET /karya/{project:slug} — detail satu karya yang sudah terbit. */
    public function show(Project $project): View
    {
        $project->load(['service', 'images']);
        abort_unless($project->isPubliclyVisible(), 404);

        $service = $project->service;

        // Galeri publik: hanya versi watermark. Selama belum ada gambar, tampil placeholder tiruan.
        $gallery = $project->images->map(fn (ProjectImage $img) => [
            'src' => $img->public_watermark_path,
            'alt' => $img->alt_text,
            'hue' => ProjectCard::hue($project->slug.$img->id),
        ])->all();

        if ($gallery === [] && $project->cover_image_path) {
            $gallery[] = ['src' => $project->cover_image_path, 'alt' => $project->title, 'hue' => 0];
        }

        if ($gallery === []) {
            $gallery = array_map(fn (int $i) => [
                'src' => null,
                'alt' => "{$project->title} — gambar contoh {$i}",
                'hue' => ProjectCard::hue($project->slug.$i),
            ], [1, 2, 3]);
        }

        // Posisi di antara karya terbit layanan ini, dengan urutan yang sama seperti galeri.
        $nav = ProjectNavigation::for($project);
        $neighbour = fn (?Project $p) => $p ? ['title' => $p->title, 'url' => route('projects.show', $p)] : null;
        $related = $nav->related()->map(fn (Project $p) => ProjectCard::from($p))->all();

        return view('projects.show', [
            'project' => ProjectCard::from($project) + ['description' => $project->description, 'live_url' => $project->live_url],
            'service' => ServiceController::card($service),
            'gallery' => $gallery,
            'related' => $related,
            'previous' => $neighbour($nav->previous()),
            'next' => $neighbour($nav->next()),
            'position' => $nav->position(),
            'siblingCount' => $nav->count(),
            ...self::contactLinks($project),
        ]);
    }

    /**
     * Tautan "Mau yang serupa?" yang menyebut judul karya.
     *
     * @return array{whatsappUrl: string, emailUrl: string}
     */
    public static function contactLinks(Project $project): array
    {
        $brand = MockData::brand();

        return [
            'whatsappUrl' => MockData::whatsappUrl(
                $brand['whatsapp'],
                "Halo Kak Alif, saya lihat karya \"{$project->title}\" di website ASD Production dan ingin membuat yang serupa.",
            ),
            'emailUrl' => MockData::emailUrl("Ingin karya seperti \"{$project->title}\""),
        ];
    }
}
