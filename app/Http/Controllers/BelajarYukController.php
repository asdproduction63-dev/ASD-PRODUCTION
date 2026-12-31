<?php

namespace App\Http\Controllers;

use App\Models\Project;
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
     * ke rumah), daftar kelas per kategori, alur, Buku Ngaji, dan FAQ. Kelas masih data tiruan (MockCourses);
     * alur & FAQ diambil dari konten layanan Belajar Yuk!! di database bila tersedia.
     */
    public function __invoke(): View
    {
        // Tautan kelas menuju situs Belajar Yuk!! yang sudah tayang (lihat BelajarYukLinks).
        $courses = collect(MockCourses::all())->map(fn (array $c) => MockCourses::present($c));
        $categories = collect(MockCourses::CATEGORIES)->map(fn (array $meta, string $key) => $meta + [
            'courses' => $courses->where('category', $key)->values()->all(),
            'url' => BelajarYukLinks::forCategory($key),
        ])->values()->all();

        $service = Service::where('slug', 'belajar-yuk')->where('is_active', true)->first();
        $content = $service ? ServicePage::content($service) : ['process' => Service::defaultProcess(), 'faqs' => []];

        return view('belajar-yuk.index', [
            'categories' => $categories,
            'courseCount' => count($courses),
            'process' => $content['process'],
            'faqs' => $content['faqs'],
            'bukuNgajiUrl' => Project::publiclyVisible()->where('slug', 'buku-ngaji-digital-belajar-yuk')->exists()
                ? route('projects.show', 'buku-ngaji-digital-belajar-yuk') : null,
            'akademikUrl' => BelajarYukLinks::AKADEMIK,
            'ngajiUrl' => BelajarYukLinks::NGAJI,
            'whatsappUrl' => MockData::whatsappUrl(MockData::WHATSAPP, 'Halo Kak Alif, saya ingin bertanya tentang Belajar Yuk!!.'),
        ]);
    }
}
