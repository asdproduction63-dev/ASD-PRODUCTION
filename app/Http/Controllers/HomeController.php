<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Support\MockCourses;
use App\Support\WorkHighlights;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Gambar kartu layanan. Gambar contoh membawa keterangannya sendiri. */
    private const SERVICE_IMAGES = [
        'pembuatan-website' => ['src' => 'images/projects/yarka/beranda.jpg', 'alt' => 'Website Yarka', 'notice' => null],
        'desain-grafis' => ['src' => 'images/projects/desain-contoh/bangunan-2.jpg', 'alt' => 'Contoh identitas toko bangunan', 'notice' => WorkHighlights::DESIGN_SAMPLE],
        'fotografi' => ['src' => 'images/projects/fotografi-ai/batik-1.jpg', 'alt' => 'Contoh foto produk batik', 'notice' => WorkHighlights::AI_SAMPLE],
        'belajar-yuk' => ['src' => 'images/projects/belajaryuk-akademik/beranda.jpg', 'alt' => 'Halaman BelajarYuk Akademik', 'notice' => null],
    ];

    private const COURSES = ['iqro-anak', 'matematika-sd', 'tahsin-dewasa'];

    public function __invoke(Request $request): View|RedirectResponse
    {
        $services = Service::active()->get();

        // Formulir kontak kini di /kontak; tautan lama /?layanan=slug tetap sampai ke sana.
        if ($selected = $services->firstWhere('slug', $request->query('layanan'))) {
            return redirect()->to(route('contact', ['layanan' => $selected->slug]).'#kontak');
        }

        return view('home', [
            'services' => $services->map(fn (Service $service) => [
                'slug' => $service->slug,
                'name' => $service->name,
                'short_description' => $service->short_description,
                'image' => self::SERVICE_IMAGES[$service->slug] ?? null,
            ])->all(),
            'works' => WorkHighlights::pick(4),
            'courses' => collect(self::COURSES)
                ->map(fn (string $slug) => MockCourses::find($slug))
                ->filter()
                ->map(fn (array $course) => [
                    'title' => $course['title'],
                    'price_label' => MockCourses::rupiah($course['price']).' / bulan',
                ])->all(),
        ]);
    }
}
