<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Support\MockData;
use App\Support\ProjectNavigation;
use App\Support\ProjectStory;
use App\Support\WorkHighlights;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /** GET /karya/{project:slug} — detail satu karya yang sudah terbit. */
    public function show(Project $project): View
    {
        $project->load(['service', 'images']);
        abort_unless($project->isPubliclyVisible(), 404);

        $service = $project->service;

        $story = ProjectStory::for($project->slug);
        $captions = $story['captions'] ?? [];

        // Galeri publik: hanya versi watermark. Karya tanpa gambar tidak menampilkan galeri.
        $images = $project->images->map(fn (ProjectImage $img) => ['src' => $img->public_watermark_path, 'alt' => $img->alt_text]);
        $cover = $project->cover_image_path;
        if ($cover && ! $images->contains('src', $cover) && ($images->isEmpty() || isset($captions[$cover]))) {
            $images->push(['src' => $cover, 'alt' => $captions[$cover] ?? $project->title]);
        }
        $gallery = $images->map(fn (array $img) => $img + ['caption' => $captions[$img['src']] ?? $img['alt']])->all();

        // Posisi di antara karya terbit layanan ini, dengan urutan yang sama seperti galeri.
        $nav = ProjectNavigation::for($project);
        $neighbour = fn (?Project $p) => $p ? ['title' => $p->title, 'url' => route('projects.show', $p)] : null;
        $related = $nav->related(2)->map(fn (Project $p) => WorkHighlights::card($p->setRelation('service', $service)))->all();

        return view('projects.show', [
            'project' => WorkHighlights::card($project) + ['description' => $project->description, 'live_url' => $project->live_url],
            'story' => $story,
            'facts' => $story['facts'] ?? array_filter([
                'Klien' => $project->client_name,
                'Tahun' => $project->year,
                'Layanan' => $service->name,
            ]),
            'modules' => ProjectStory::modules($project->description),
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
