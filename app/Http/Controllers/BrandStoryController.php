<?php

namespace App\Http\Controllers;

use App\Support\MockData;
use App\Support\WorkHighlights;
use Illuminate\View\View;

class BrandStoryController extends Controller
{
    /** GET /cerita-brand: halaman Tentang (siapa kami, nilai, makna logo, cara kerja, karya). */
    public function show(): View
    {
        // Foto Alif: dipakai bila file ada di public/images/brand/ (webp lebih dulu, lalu jpg).
        $photo = collect(['alif.webp', 'alif.jpg'])
            ->first(fn ($file) => is_file(public_path('images/brand/'.$file)));

        return view('brand.story', [
            'story' => MockData::brandStory(),
            'works' => WorkHighlights::pick(2),
            'ownerPhoto' => $photo ? asset('images/brand/'.$photo) : null,
        ]);
    }
}
