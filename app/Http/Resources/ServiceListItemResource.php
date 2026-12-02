<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Satu layanan aktif untuk daftar layanan publik. Tanpa id internal, status aktif, atau urutan.
 *
 * @mixin \App\Models\Service
 */
class ServiceListItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'short_description' => $this->short_description,
            'highlights' => $this->highlights ?? [],
            'tags' => $this->pageContent()['tags'],
            'icon_url' => $this->icon_path ? asset($this->icon_path) : null,
            // Hanya karya yang sudah terbit (withCount di controller).
            'projects_count' => (int) $this->projects_count,
            'url' => route('services.show', $this->resource),
        ];
    }
}
