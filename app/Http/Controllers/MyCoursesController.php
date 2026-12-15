<?php

namespace App\Http\Controllers;

use App\Support\ParticipantCourses;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * GET /belajar-yuk/kelas-saya: kelas milik peserta yang sedang login (middleware auth + student).
 * Halaman HTML untuk peramban; JSON bila diminta (Accept: application/json) untuk dipakai ulang
 * oleh antarmuka lain. Hanya kelas milik akun ini yang pernah dikirim.
 */
class MyCoursesController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $user = $request->user();
        $classes = ParticipantCourses::for($user);
        $activeCount = count(array_filter($classes, fn ($c) => $c['status'] === 'active'));

        if ($request->wantsJson()) {
            $fields = ['slug', 'title', 'category', 'category_label', 'level', 'schedule_note', 'status', 'enrolled_at', 'expired_at', 'material_count', 'url', 'materials_url', 'renew_url'];

            return response()->json([
                'data' => array_map(fn (array $c) => array_intersect_key($c, array_flip($fields)), $classes),
                'meta' => ['active_count' => $activeCount, 'total' => count($classes)],
            ])->header('Cache-Control', 'private, no-store');
        }

        return view('belajar-yuk.my-courses', [
            'participant' => ['name' => $user->name, 'email' => $user->email],
            'classes' => $classes,
            'activeCount' => $activeCount,
        ]);
    }
}
