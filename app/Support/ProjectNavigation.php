<?php

namespace App\Support;

use App\Models\Project;
use Illuminate\Support\Collection;

/**
 * Posisi satu karya di antara karya terbit layanannya (urutan galeri), dipakai halaman
 * detail web dan API: sebelumnya/berikutnya, nomor urut, dan karya terkait.
 */
final class ProjectNavigation
{
    /** @param  Collection<int, Project>  $siblings */
    private function __construct(
        public readonly Collection $siblings,
        public readonly int $index,
    ) {}

    public static function for(Project $project): self
    {
        $siblings = $project->service->projects()->published()->galleryOrder()
            ->get(['id', 'service_id', 'title', 'slug', 'client_name', 'year', 'summary', 'cover_image_path', 'is_featured']);

        return new self($siblings, (int) $siblings->search(fn (Project $p) => $p->is($project)));
    }

    /** Nomor urut mulai dari 1. */
    public function position(): int
    {
        return $this->index + 1;
    }

    public function count(): int
    {
        return $this->siblings->count();
    }

    public function previous(): ?Project
    {
        return $this->index > 0 ? $this->siblings[$this->index - 1] : null;
    }

    public function next(): ?Project
    {
        return $this->siblings[$this->index + 1] ?? null;
    }

    /** @return Collection<int, Project> karya lain di layanan yang sama, urutan galeri */
    public function related(int $limit = 3): Collection
    {
        // Catatan: jangan pakai except($index) — di Eloquent Collection except() memakai primary key.
        return $this->siblings->reject(fn (Project $p, int $i) => $i === $this->index)->take($limit)->values();
    }
}
