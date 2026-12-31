<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Support\WorkHighlights;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /** GET /karya — galeri semua karya terbit, bisa disaring per layanan. */
    public function index(): View
    {
        $services = Service::active()
            ->with(['projects' => fn ($q) => $q->published()->galleryOrder()])
            ->get();

        $works = $services->flatMap(fn (Service $service) => $service->projects
            ->map(fn (Project $p) => ['group' => $service->slug] + WorkHighlights::card($p->setRelation('service', $service))));

        $groups = $services->map(fn (Service $service) => ServiceController::card($service) + [
            'count' => $service->projects->count(),
        ])->all();

        return view('portfolio.index', [
            'groups' => $groups,
            // Karya bergambar lebih dulu; selebihnya tetap urutan layanan dan galeri
            'works' => $works->sortBy(fn (array $w) => $w['cover_image_path'] === null)->values()->all(),
        ]);
    }
}
