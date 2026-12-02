<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceSummaryResource;
use App\Services\HomeSummary;
use App\Support\MockData;
use Illuminate\Http\JsonResponse;

/**
 * GET /api/beranda — ringkasan publik halaman utama.
 */
class HomeSummaryController extends Controller
{
    public function __invoke(HomeSummary $summary): JsonResponse
    {
        // Profil brand belum punya tabel (brand_profiles menyusul di fitur Cerita Brand).
        $brand = MockData::brand();

        return response()->json([
            'data' => [
                'brand' => [
                    'brand_name' => $brand['brand_name'],
                    'owner_name' => $brand['owner_name'],
                    'tagline' => $brand['tagline'],
                    'intro' => $brand['intro'],
                    'contact' => [
                        'whatsapp_url' => $brand['whatsapp_url'],
                        'email' => $brand['email'],
                    ],
                ],
                'services' => ServiceSummaryResource::collection($summary->services())->resolve(),
            ],
        ])->setPublic()->setMaxAge(300);
    }
}
