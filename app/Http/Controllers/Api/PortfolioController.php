<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectCardResource;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * GET /api/karya — semua karya terbit, dikelompokkan per layanan aktif (sama seperti halaman /karya).
 * Layanan tanpa karya tetap ikut dengan daftar kosong, supaya klien bisa menampilkan state kosong.
 *
 * Query opsional:
 *  - layanan   slug layanan, hanya kembalikan kelompok itu
 *  - featured  1 = hanya karya pilihan
 *  - sort      unggulan (bawaan) | terbaru | terlama
 */
class PortfolioController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'layanan' => ['sometimes', 'string', 'max:120'],
            'featured' => ['sometimes', 'boolean'],
            'sort' => ['sometimes', Rule::in(Project::SORTS)],
        ]);
        $sort = $filters['sort'] ?? Project::SORT_FEATURED;

        $services = Service::active()
            ->when($request->filled('layanan'), fn ($q) => $q->where('slug', $request->string('layanan')))
            ->with(['projects' => fn ($q) => $q->published()
                ->when($request->boolean('featured'), fn ($q) => $q->featured())
                ->sortedBy($sort)])
            ->get();

        if ($request->filled('layanan') && $services->isEmpty()) {
            abort(404, 'Layanan tidak ditemukan.');
        }

        $groups = $services->map(fn (Service $service) => [
            'service' => [
                'slug' => $service->slug,
                'name' => $service->name,
                'short_description' => $service->short_description,
                'icon_url' => $service->icon_path ? asset($service->icon_path) : null,
                'url' => route('services.show', $service),
            ],
            'projects_count' => $service->projects->count(),
            'projects' => ProjectCardResource::collection($service->projects)->resolve(),
        ]);

        return response()->json([
            'data' => $groups->all(),
            'meta' => ['total' => $groups->sum('projects_count'), 'sort' => $sort],
        ])->setPublic()->setMaxAge(300);
    }
}
