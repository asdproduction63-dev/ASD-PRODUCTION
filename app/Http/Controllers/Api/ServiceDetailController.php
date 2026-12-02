<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectCardResource;
use App\Models\Service;
use App\Support\MockData;
use App\Support\ServicePage;
use Illuminate\Http\JsonResponse;

/**
 * GET /api/layanan/{slug} — detail satu layanan aktif: deskripsi, konten halaman
 * (jalur, proses, FAQ, dll.), kontak, dan karya terbit dengan urutan galeri.
 */
class ServiceDetailController extends Controller
{
    public function __invoke(Service $service): JsonResponse
    {
        abort_unless($service->is_active, 404);

        $brand = MockData::brand();
        $content = ServicePage::content($service);
        // Template pesan mentah tidak perlu dikirim; cukup tautan WhatsApp siap pakai.
        $content['paths'] = array_map(fn (array $path) => array_diff_key($path, ['whatsapp' => true]), $content['paths']);

        $projects = $service->projects()->published()->galleryOrder()->get();

        return response()->json([
            'data' => [
                'slug' => $service->slug,
                'name' => $service->name,
                'short_description' => $service->short_description,
                'description' => $service->description,
                'highlights' => $service->highlights ?? [],
                'icon_url' => $service->icon_path ? asset($service->icon_path) : null,
                'url' => route('services.show', $service),
                ...$content,
                'contact' => [
                    'whatsapp_url' => MockData::whatsappUrl(
                        $brand['whatsapp'],
                        "Halo Kak Alif, saya tertarik dengan layanan {$service->name} dari ASD Production.",
                    ),
                    'email' => $brand['email'],
                ],
                'projects' => ProjectCardResource::collection($projects)->resolve(),
            ],
        ])->setPublic()->setMaxAge(300);
    }
}
