<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Support\ProjectCard;
use App\Support\MockData;
use Illuminate\View\View;

class BrandStoryController extends Controller
{
    /** GET /cerita-brand — filosofi logo, tipografi, warna, dan sosok di balik ASD Production. */
    public function show(): View
    {
        // Foto Alif: dipakai bila file ada di public/images/brand/ (webp lebih dulu, lalu jpg).
        $photo = collect(['alif.webp', 'alif.jpg'])
            ->first(fn ($file) => is_file(public_path('images/brand/'.$file)));

        // Ajakan portofolio: karya pilihan terbaru, maksimal satu per layanan, 3 karya.
        $highlights = Project::publiclyVisible()->featured()->with('service:id,name')
            ->orderByDesc('year')->orderByDesc('id')->get()
            ->unique('service_id')->take(3)
            ->map(fn (Project $p) => ProjectCard::from($p) + ['service_name' => $p->service->name])
            ->values()->all();

        return view('brand.story', [
            'story' => MockData::brandStory(),
            'highlights' => $highlights,
            'contactFormUrl' => route('contact').'#kontak',
            'ownerPhoto' => $photo ? asset('images/brand/'.$photo) : null,
            'ownerWhatsappUrl' => MockData::whatsappUrl(MockData::WHATSAPP, 'Halo Kak Alif, saya baca cerita brand ASD Production dan ingin ngobrol langsung.'),
            'services' => Service::active()->get(['slug', 'name'])->map(fn (Service $s) => [
                'name' => $s->name,
                'icon' => $s->iconName(),
                'url' => route('services.show', $s),
            ])->all(),
        ]);
    }
}
