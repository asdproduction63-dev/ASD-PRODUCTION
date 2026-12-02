<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;

/**
 * Sumber data tunggal untuk ringkasan halaman utama:
 * layanan aktif (urut sort_order), masing-masing dengan karya pilihan yang sudah terbit.
 * Dipakai oleh endpoint JSON publik dan bisa dipakai langsung oleh halaman Blade.
 */
class HomeSummary
{
    public const FEATURED_PER_SERVICE = 3;

    /** @return Collection<int, Service> dengan relasi featuredProjects sudah dimuat */
    public function services(int $perService = self::FEATURED_PER_SERVICE): Collection
    {
        return Service::query()
            ->active()
            ->with(['projects' => fn ($query) => $query
                ->published()
                ->featured()
                ->orderByDesc('year')
                ->orderByDesc('id')
                ->limit($perService),
            ])
            ->get();
    }
}
