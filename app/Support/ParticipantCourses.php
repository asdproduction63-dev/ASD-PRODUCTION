<?php

namespace App\Support;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/** Kelas milik satu peserta (dari tabel enrollments), siap untuk tampilan maupun JSON. */
class ParticipantCourses
{
    /**
     * Kelas peserta: yang aksesnya aktif lebih dulu, lalu pendaftaran terbaru.
     * Status "active" hanya bila Enrollment::grantsAccess() (status active DAN belum lewat masa akses).
     *
     * @return list<array<string, mixed>>
     */
    public static function for(User $user): array
    {
        $classes = $user->enrollments()
            ->with(['course' => fn ($q) => $q->withCount('materials')])
            ->latest('enrolled_at')
            ->get()
            ->map(function (Enrollment $enrollment) {
                $course = $enrollment->course;
                $active = $enrollment->grantsAccess();

                return MockCourses::present($course->only([
                    'slug', 'title', 'category', 'subject', 'level', 'description', 'topics', 'schedule_note', 'price', 'session_duration_minutes',
                ])) + [
                    'status' => $active ? 'active' : 'expired',
                    'enrolled_at' => $enrollment->enrolled_at->toIso8601String(),
                    'expired_at' => $enrollment->expired_at?->toIso8601String(),
                    'enrolled_label' => $enrollment->enrolled_at->locale('id')->translatedFormat('j F Y'),
                    'expired_label' => $enrollment->expired_at?->locale('id')->translatedFormat('j F Y'),
                    'material_count' => $course->materials_count,
                    'materials_url' => $active && Route::has('participant.materials') ? route('participant.materials', $course->slug) : null,
                    'renew_url' => MockParticipant::renewUrl($course->title),
                ];
            })
            ->all();

        usort($classes, fn ($a, $b) => ($a['status'] !== 'active') <=> ($b['status'] !== 'active'));

        return $classes;
    }

    /** Ringkasan kelas aktif untuk navigasi area belajar: list<array{slug, title}>. */
    public static function activeFor(User $user): array
    {
        return array_values(array_map(
            fn (array $c) => ['slug' => $c['slug'], 'title' => $c['title']],
            array_filter(self::for($user), fn (array $c) => $c['status'] === 'active'),
        ));
    }
}
