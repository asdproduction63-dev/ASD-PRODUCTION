<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceListItemResource;
use App\Models\Service;
use Illuminate\Http\JsonResponse;

/**
 * GET /api/layanan — daftar layanan aktif sesuai urutan tampilan, beserta jumlah karya terbitnya.
 */
class ServiceListController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $services = Service::active()
            ->withCount(['projects' => fn ($q) => $q->published()])
            ->get();

        return response()->json([
            'data' => ServiceListItemResource::collection($services)->resolve(),
        ])->setPublic()->setMaxAge(300);
    }
}
