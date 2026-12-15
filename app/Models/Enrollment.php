<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    /** @use HasFactory<\Database\Factories\EnrollmentFactory> */
    use HasFactory;

    public const STATUSES = ['active', 'expired'];

    protected $fillable = ['user_id', 'course_id', 'status', 'enrolled_at', 'expired_at', 'notes'];

    protected function casts(): array
    {
        return [
            'enrolled_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Akses benar-benar aktif: status active DAN masa akses belum lewat.
     * Status active dengan expired_at yang sudah lewat tetap dianggap berakhir
     * (tidak perlu menunggu admin/cron mengubah statusnya).
     */
    public function grantsAccess(): bool
    {
        return $this->status === 'active'
            && ($this->expired_at === null || $this->expired_at->isFuture());
    }

    /** @param Builder<self> $query */
    public function scopeGrantingAccess(Builder $query): void
    {
        $query->where('status', 'active')
            ->where(fn (Builder $q) => $q->whereNull('expired_at')->orWhere('expired_at', '>', now()));
    }
}
