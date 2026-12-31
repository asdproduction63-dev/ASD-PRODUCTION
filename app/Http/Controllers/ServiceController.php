<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Support\MockData;
use App\Support\ServicePage;
use App\Support\WorkHighlights;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /** Punya bagian sendiri di /layanan (ajakan kuning), jadi tidak ikut daftar layanan. */
    private const CLASSES = 'belajar-yuk';

    /** GET /layanan — daftar semua layanan aktif. */
    public function index(): View
    {
        $services = Service::active()->withCount(['projects' => fn ($q) => $q->published()])->get();

        return view('services.index', [
            'services' => $services->map(fn (Service $s) => self::card($s) + [
                'projects_count' => $s->projects_count,
                'whatsapp_url' => self::whatsappUrl($s),
            ])->reject(fn (array $s) => $s['slug'] === self::CLASSES)->values()->all(),
            'brand' => MockData::brand(),
            'faqs' => MockData::serviceFaqs(),
        ]);
    }

    /** GET /layanan/{service:slug} — detail satu layanan beserta karyanya. */
    public function show(Service $service): View
    {
        abort_unless($service->is_active, 404);

        $projects = $service->projects()->published()->with('service:id,name')->galleryOrder()->get();

        $allServices = Service::active()->get()->map(fn (Service $s) => self::card($s));

        $extras = ServicePage::content($service);

        return view('services.show', [
            'allServices' => $allServices->all(),
            'service' => self::card($service) + ['description' => $service->description],
            'projects' => $projects->map(fn ($p) => WorkHighlights::card($p))->all(),
            'extras' => $extras,
            'otherServices' => $allServices->where('slug', '!=', $service->slug)->values()->all(),
            'emailUrl' => MockData::emailUrl("Tanya layanan {$service->name} | ASD Production"),
            'whatsappUrl' => self::whatsappUrl($service),
        ]);
    }

    private static function whatsappUrl(Service $service): string
    {
        return MockData::whatsappUrl(
            MockData::brand()['whatsapp'],
            "Halo Kak Alif, saya tertarik dengan layanan {$service->name} dari ASD Production.",
        );
    }

    /** Bentuk data satu layanan, dipakai kartu dan tab layanan. */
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
