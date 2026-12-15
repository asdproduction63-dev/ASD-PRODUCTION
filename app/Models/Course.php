<?php

namespace App\Models;

use App\Support\MockCourses;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;

    protected $fillable = [
        'slug', 'title', 'category', 'subject', 'level', 'description', 'topics',
        'schedule_note', 'price', 'session_duration_minutes', 'is_active', 'sort_order',
    ];

    /** Nilai kolom category yang sah (sama dengan kunci MockCourses::CATEGORIES). */
    public static function categories(): array
    {
        return array_keys(MockCourses::CATEGORIES);
    }

    protected function casts(): array
    {
        return [
            'topics' => 'array',
            'price' => 'integer',
            'session_duration_minutes' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function materials(): HasMany
    {
        return $this->hasMany(CourseMaterial::class)->orderBy('sort_order')->orderBy('id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withPivot(['status', 'enrolled_at', 'expired_at'])->withTimestamps();
    }

    /** @param Builder<self> $query */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
}
