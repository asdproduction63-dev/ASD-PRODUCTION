<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Services\HomeSummary;
use App\Support\MockData;
use App\Support\ProjectCard;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request, HomeSummary $summary): View
    {
        $services = $summary->services();

        // ?layanan=slug (dari halaman layanan) → layanan itu langsung terpilih di formulir kontak.
        $selected = $services->firstWhere('slug', $request->query('layanan'))?->slug;

        return view('home', [
            'selectedService' => $selected,
            'brand' => MockData::brand(),
            'services' => $services->map(fn (Service $service) => [
                'slug' => $service->slug,
                'name' => $service->name,
                'icon' => $service->iconName(),
                'icon_url' => $service->icon_path ? asset($service->icon_path) : null,
                'short_description' => $service->short_description,
                'highlights' => $service->highlights ?? [],
            ])->all(),
            'featured' => $services->mapWithKeys(fn (Service $service) => [
                // Semua karya di sini memang karya pilihan, jadi label "Pilihan" tidak perlu ditampilkan.
                $service->slug => $service->projects
                    ->map(fn (Project $project) => ['is_featured' => false] + ProjectCard::from($project))
                    ->all(),
            ])->all(),
        ]);
    }
}
