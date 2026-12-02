<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Support\MockData;
use Illuminate\View\View;

class BrandStoryController extends Controller
{
    /** GET /cerita-brand — filosofi logo, tipografi, warna, dan sosok di balik ASD Production. */
    public function show(): View
    {
        return view('brand.story', [
            'story' => MockData::brandStory(),
            'services' => Service::active()->get(['slug', 'name'])->map(fn (Service $s) => [
                'name' => $s->name,
                'icon' => $s->iconName(),
                'url' => route('services.show', $s),
            ])->all(),
        ]);
    }
}
