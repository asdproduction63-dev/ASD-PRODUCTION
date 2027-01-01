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
     * GET /belajar-yuk: beranda Belajar Yuk!!, mengantar ke dua situs (agama & akademik)
     * untuk kelas dan jadwalnya, lalu alur, Buku Ngaji, dan FAQ;
     * alur & FAQ diambil dari konten layanan Belajar Yuk!! di database bila tersedia.
     */
    public function __invoke(): View
    {
        $service = Service::where('slug', 'belajar-yuk')->where('is_active', true)->first();
        $content = $service ? ServicePage::content($service) : ['process' => Service::defaultProcess(), 'faqs' => []];

        return view('belajar-yuk.index', [
            'sites' => array_map(fn (array $site) => $site + ['ask' => MockCourses::askLinks($site['title'])], BelajarYukLinks::sites()),
            'process' => $content['process'],
            'faqs' => $content['faqs'],
            'akademikUrl' => BelajarYukLinks::AKADEMIK,
            'ngajiUrl' => BelajarYukLinks::NGAJI,
            'whatsappUrl' => MockData::whatsappUrl(MockData::WHATSAPP, 'Halo Kak Alif, saya ingin bertanya tentang Belajar Yuk!!.'),
        ]);
    }
}
