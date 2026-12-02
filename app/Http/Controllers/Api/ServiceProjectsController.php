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
 * GET /api/layanan/{slug}/karya — karya terbit satu layanan, urutan galeri (pilihan dulu,
 * lalu terbaru), dengan halaman (pagination).
 *
 * Query opsional:
 *  - per_page  jumlah per halaman, 1–24 (bawaan 9 = tiga baris grid)
 *  - featured  1 = hanya karya pilihan
 *  - year      tahun karya, mis. 2025
 *  - sort      unggulan (bawaan) | terbaru | terlama
 */
class ServiceProjectsController extends Controller
{
    public function __invoke(Request $request, Service $service): JsonResponse
    {
        abort_unless($service->is_active, 404);

        $filters = $request->validate([
            'per_page' => ['sometimes', 'integer', 'between:1,24'],
            'featured' => ['sometimes', 'boolean'],
            'year' => ['sometimes', 'integer', 'between:1900,2100'],
            'sort' => ['sometimes', Rule::in(Project::SORTS)],
        ]);
        $sort = $filters['sort'] ?? Project::SORT_FEATURED;

        $projects = $service->projects()
            ->published()
            ->when($request->boolean('featured'), fn ($q) => $q->featured())
            ->when(isset($filters['year']), fn ($q) => $q->where('year', $filters['year']))
            ->sortedBy($sort)
            ->paginate($filters['per_page'] ?? 9)
            ->withQueryString();

        return ProjectCardResource::collection($projects)
            ->additional([
                'service' => ['slug' => $service->slug, 'name' => $service->name],
                'sort' => $sort,
            ])
            ->response()
            ->setPublic()
            ->setMaxAge(300);
    }
}
