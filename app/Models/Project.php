<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'service_id', 'title', 'slug', 'client_name', 'year', 'summary',
        'description', 'cover_image_path', 'live_url', 'is_featured', 'status',
    ];

    protected $attributes = [
        'status' => self::STATUS_DRAFT,
        'is_featured' => false,
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'year' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /** Pilihan urutan galeri yang boleh diminta lewat API (?sort=). */
    public const SORT_FEATURED = 'unggulan';
    public const SORT_NEWEST = 'terbaru';
    public const SORT_OLDEST = 'terlama';
    public const SORTS = [self::SORT_FEATURED, self::SORT_NEWEST, self::SORT_OLDEST];

    /** Urutan tampil di galeri & halaman layanan: karya pilihan dulu, lalu terbaru. */
    public function scopeGalleryOrder(Builder $query): void
    {
        $query->sortedBy(self::SORT_FEATURED);
    }

    /**
     * Urutan galeri:
     *  - unggulan: karya pilihan dulu, lalu tahun terbaru (bawaan)
     *  - terbaru:  tahun terbaru, tanpa memandang pilihan
     *  - terlama:  tahun terlama
     * Karya tanpa tahun selalu di akhir (sama di MySQL & SQLite); id sebagai penentu akhir yang stabil.
     */
    public function scopeSortedBy(Builder $query, string $sort): void
    {
        if ($sort === self::SORT_FEATURED) {
            $query->orderByDesc('is_featured');
        }

        $query->orderByRaw('year IS NULL');

        $sort === self::SORT_OLDEST
            ? $query->orderBy('year')->orderBy('id')
            : $query->orderByDesc('year')->orderByDesc('id');
    }

    /**
     * Aturan tunggal "boleh dilihat publik": sudah terbit DAN layanannya aktif.
     * Dipakai untuk query karya yang tidak lewat relasi layanan aktif.
     */
    public function scopePubliclyVisible(Builder $query): void
    {
        $query->published()->whereHas('service', fn (Builder $q) => $q->where('is_active', true));
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    /** Padanan scopePubliclyVisible() untuk satu model (halaman/API detail). */
    public function isPubliclyVisible(): bool
    {
        return $this->isPublished() && (bool) $this->service?->is_active;
    }
}
