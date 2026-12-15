<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Siapa boleh membuka materi sebuah kelas: hanya peserta (role student) yang terdaftar di kelas
 * itu dengan akses yang masih berlaku (Enrollment::grantsAccess).
 * - Tidak terdaftar → 404 (tidak membocorkan bahwa kelas/materinya ada).
 * - Terdaftar tetapi akses berakhir → ditolak dengan kode "expired" (halaman perpanjang).
 */
class CoursePolicy
{
    public function viewMaterials(User $user, Course $course): Response
    {
        if (! $user->isStudent()) {
            return Response::denyAsNotFound();
        }

        $enrollment = $user->enrollments()->where('course_id', $course->id)->first();

        return match (true) {
            $enrollment === null => Response::denyAsNotFound(),
            ! $enrollment->grantsAccess() => Response::deny('Akses kelas sudah berakhir.', 'expired'),
            default => Response::allow(),
        };
    }
}
