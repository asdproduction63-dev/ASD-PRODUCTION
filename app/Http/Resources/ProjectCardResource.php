<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Data karya untuk kartu publik. Sengaja tanpa id internal, status,
 * atau path gambar asli — hanya yang aman ditampilkan ke pengunjung.
 *
 * @mixin \App\Models\Project
 */
class ProjectCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'client_name' => $this->client_name,
            'year' => $this->year,
            'summary' => $this->summary,
            // cover_image_path selalu versi publik (watermark/thumbnail).
            'cover_image_url' => $this->cover_image_path ? asset($this->cover_image_path) : null,
            'is_featured' => (bool) $this->is_featured,
            'url' => route('projects.show', $this->resource),
        ];
    }
}
