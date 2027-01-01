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
            ])->all(),
            'works' => WorkHighlights::pick(4),
            'courses' => collect(self::COURSES)
                ->map(fn (string $slug) => MockCourses::find($slug))
                ->filter()
                ->map(fn (array $course) => [
                    'title' => $course['title'],
                    'price' => $course['price'],
                    'ask' => MockCourses::askLinks($course['title']),
                ])->all(),
        ]);
    }
}
