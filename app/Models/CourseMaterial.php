<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseMaterial extends Model
{
    /** @use HasFactory<\Database\Factories\CourseMaterialFactory> */
    use HasFactory;

    public const FILE_TYPES = ['PDF', 'Video'];

    protected $fillable = ['course_id', 'title', 'description', 'file_type', 'file_path_private', 'is_downloadable', 'sort_order'];

    /** Lokasi file privat tidak pernah ikut ke JSON/array (API, @js, log). */
    protected $hidden = ['file_path_private'];

    protected function casts(): array
    {
        return [
            'is_downloadable' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
