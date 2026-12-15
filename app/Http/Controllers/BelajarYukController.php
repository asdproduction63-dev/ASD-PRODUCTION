<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Support\BelajarYukLinks;
use App\Support\MockCourses;
use App\Support\MockData;
use App\Support\ServicePage;
use Illuminate\View\View;

class BelajarYukController extends Controller
{
    /**
     * GET /belajar-yuk: beranda Belajar Yuk!!, menyatukan dua jalur belajar (kelas online & private
     * ke rumah), kategori kelas, kelas unggulan, alur, dan FAQ. Kelas masih data tiruan (MockCourses);
     * alur & FAQ diambil dari konten layanan Belajar Yuk!! di database bila tersedia.
     */
    public function __invoke(): View
    {
        // Tautan kelas menuju situs Belajar Yuk!! yang sudah tayang (lihat BelajarYukLinks).
        $courses = array_map(
            fn ($c) => ['url' => BelajarYukLinks::forCategory($c['category'])] + MockCourses::present($c),
            MockCourses::all(),
        );

        $categories = [];
        foreach (MockCourses::CATEGORIES as $key => $meta) {
            $inCategory = array_values(array_filter($courses, fn ($c) => $c['category'] === $key));
            $categories[] = $meta + [
                'count' => count($inCategory),
                'subjects' => array_values(array_unique(array_column($inCategory, 'subject'))),
                'url' => BelajarYukLinks::forCategory($key),
            ];
        }

        // Kelas unggulan: satu dari tiap kategori lebih dulu, lalu sisanya; maksimal 3.
        $featured = [];
        foreach (array_keys(MockCourses::CATEGORIES) as $key) {
            foreach ($courses as $c) {
                if ($c['category'] === $key) { $featured[] = $c; break; }
            }
        }
        foreach ($courses as $c) {
            if (count($featured) >= 3) break;
            if (! in_array($c, $featured, true)) $featured[] = $c;
        }

        $service = Service::where('slug', 'belajar-yuk')->where('is_active', true)->first();
        $content = $service ? ServicePage::content($service) : ['process' => Service::defaultProcess(), 'faqs' => []];

        return view('belajar-yuk.index', [
            'categories' => $categories,
            'featured' => array_slice($featured, 0, 3),
            'courseCount' => count($courses),
            'levels' => array_values(array_intersect(MockCourses::LEVELS, array_column($courses, 'level'))),
            'process' => $content['process'],
            'faqs' => $content['faqs'],
            'akademikUrl' => BelajarYukLinks::AKADEMIK,
            'ngajiUrl' => BelajarYukLinks::NGAJI,
            'whatsappUrl' => MockData::whatsappUrl(MockData::WHATSAPP, 'Halo Kak Alif, saya ingin bertanya tentang Belajar Yuk!!.'),
        ]);
    }
}
