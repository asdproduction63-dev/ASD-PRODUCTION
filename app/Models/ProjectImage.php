<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectImage extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectImageFactory> */
    use HasFactory;

    // Tabel hanya punya created_at (PRD §6).
    const UPDATED_AT = null;

    /** Disk gambar asli: storage/app/private, tidak bisa diakses lewat URL. */
    public const ORIGINAL_DISK = 'local';

    /** Disk versi watermark & thumbnail: storage/app/public, tampil lewat /storage. */
    public const PUBLIC_DISK = 'public';

    protected $fillable = [
        'project_id', 'original_private_path', 'public_watermark_path',
        'thumbnail_path', 'alt_text', 'sort_order',
    ];

    // Lokasi gambar asli tidak boleh ikut terkirim saat model diubah ke array/JSON.
    protected $hidden = ['original_private_path'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
