<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ProjectController;
use App\Http\Resources\ProjectCardResource;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Support\ProjectNavigation;
use Illuminate\Http\JsonResponse;

/**
 * GET /api/karya/{slug} — detail satu karya terbit: info, galeri (HANYA versi watermark/thumbnail),
 * kontak, navigasi sebelumnya/berikutnya dalam layanannya, dan maksimal 3 karya terkait.
 */
class ProjectDetailController extends Controller
{
    public function __invoke(Project $project): JsonResponse
    {
        $project->load(['service', 'images']);
        abort_unless($project->isPubliclyVisible(), 404);

        $service = $project->service;
        $nav = ProjectNavigation::for($project);
        $contact = ProjectController::contactLinks($project);
        $link = fn (?Project $p) => $p ? ['title' => $p->title, 'slug' => $p->slug, 'url' => route('projects.show', $p)] : null;

        $gallery = $project->images->map(fn (ProjectImage $img) => [
            'url' => asset($img->public_watermark_path),
            'thumbnail_url' => asset($img->thumbnail_path),
            'alt' => $img->alt_text,
        ])->all();

        // Belum ada gambar galeri: pakai sampul (juga versi publik) bila ada.
        if ($gallery === [] && $project->cover_image_path) {
            $gallery[] = ['url' => asset($project->cover_image_path), 'thumbnail_url' => asset($project->cover_image_path), 'alt' => $project->title];
        }

        return response()->json([
            'data' => [
                ...(new ProjectCardResource($project))->resolve(),
                'description' => $project->description,
                'service' => [
                    'slug' => $service->slug,
                    'name' => $service->name,
                    'url' => route('services.show', $service),
                ],
                'gallery' => $gallery,
                'contact' => [
                    'whatsapp_url' => $contact['whatsappUrl'],
                    'email_url' => $contact['emailUrl'],
                ],
                'navigation' => [
                    'position' => $nav->position(),
                    'total' => $nav->count(),
                    'previous' => $link($nav->previous()),
                    'next' => $link($nav->next()),
                ],
                'related' => ProjectCardResource::collection($nav->related())->resolve(),
            ],
        ])->setPublic()->setMaxAge(300);
    }
}
