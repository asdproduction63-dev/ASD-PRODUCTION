<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Support\MockData;
use App\Support\ProjectCard;
use App\Support\ServicePage;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /** GET /layanan — daftar semua layanan aktif. */
    public function index(): View
    {
        $services = Service::active()->withCount(['projects' => fn ($q) => $q->published()])->get();

        return view('services.index', [
            'services' => $services->map(fn (Service $s) => self::card($s) + [
                'projects_count' => $s->projects_count,
                'tags' => $s->pageContent()['tags'],
            ])->all(),
        ]);
    }

    /** GET /layanan/{service:slug} — detail satu layanan beserta karyanya. */
    public function show(Service $service): View
    {
        abort_unless($service->is_active, 404);

        $projects = $service->projects()->published()->galleryOrder()->get();

        $brand = MockData::brand();
        $allServices = Service::active()->get()->map(fn (Service $s) => self::card($s));

        $extras = ServicePage::content($service);

        return view('services.show', [
            'allServices' => $allServices->all(),
            'service' => self::card($service) + ['description' => $service->description],
            'projects' => $projects->map(fn ($p) => ProjectCard::from($p))->all(),
            'extras' => $extras,
            'otherServices' => $allServices->where('slug', '!=', $service->slug)->values()->all(),
            'emailUrl' => 'mailto:'.$brand['email'].'?subject='.rawurlencode("Tanya layanan {$service->name} — ASD Production"),
            'email' => $brand['email'],
            'whatsappUrl' => MockData::whatsappUrl(
                $brand['whatsapp'],
                "Halo Kak Alif, saya tertarik dengan layanan {$service->name} dari ASD Production.",
            ),
        ]);
    }

    /** Bentuk data kartu layanan yang dipakai komponen x-service-card. */
    public static function card(Service $service): array
    {
        return [
            'slug' => $service->slug,
            'name' => $service->name,
            'icon' => $service->iconName(),
            'icon_url' => $service->icon_path ? asset($service->icon_path) : null,
            'short_description' => $service->short_description,
            'highlights' => $service->highlights ?? [],
            'url' => route('services.show', $service),
        ];
    }
}
