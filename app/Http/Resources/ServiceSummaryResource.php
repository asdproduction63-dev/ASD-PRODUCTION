<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Satu layanan beserta karya pilihannya untuk ringkasan halaman utama.
 *
 * @mixin \App\Models\Service
 */
class ServiceSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'short_description' => $this->short_description,
            'highlights' => $this->highlights ?? [],
            'icon_url' => $this->icon_path ? asset($this->icon_path) : null,
            'featured_projects' => ProjectCardResource::collection($this->whenLoaded('projects')),
        ];
    }
}
