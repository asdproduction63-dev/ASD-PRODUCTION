<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseMaterial;
use App\Support\MockCourses;
use App\Support\MockParticipant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Materi kelas untuk peserta yang login (middleware auth + student; otorisasi CoursePolicy::viewMaterials).
 *
 * - Bukan peserta kelas → 404; akses berakhir → 403 dengan ajakan perpanjang lewat WhatsApp.
 * - Materi dari kelas lain tidak bisa dibuka lewat slug kelas ini (404).
 * - File hanya lewat tautan bertanda tangan yang kedaluwarsa (LINK_MINUTES); akses dicek lagi saat
 *   tautan dibuka, file diambil dari disk privat, lokasinya tidak pernah masuk ke HTML/JSON/URL.
 */
class CourseMaterialController extends Controller
{
    public const LINK_MINUTES = 30;

    private const NO_STORE = ['Cache-Control' => 'private, no-store, max-age=0', 'X-Content-Type-Options' => 'nosniff'];

    /** GET /belajar-yuk/kelas-saya/{slug}/materi (HTML, atau JSON bila diminta) */
    public function index(Request $request, string $slug): Response|JsonResponse
    {
        $course = $this->courseOrFail($slug);
        if ($denied = $this->deny($request, $course)) {
            return $denied;
        }

        $materials = $course->materials->map(fn (CourseMaterial $m) => $this->present($m) + [
            'url' => route('participant.materials.show', ['slug' => $course->slug, 'material' => $m->id]),
        ])->all();
        $expiredAt = $request->user()->enrollments()->where('course_id', $course->id)->value('expired_at');

        if ($request->wantsJson()) {
            return response()->json([
                'course' => ['slug' => $course->slug, 'title' => $course->title],
                'data' => $materials,
            ])->withHeaders(self::NO_STORE);
        }

        return response()->view('belajar-yuk.materials', [
            'course' => $this->presentCourse($course),
            'materials' => $materials,
            'linkMinutes' => self::LINK_MINUTES,
            'expiredLabel' => $expiredAt ? \Illuminate\Support\Carbon::parse($expiredAt)->locale('id')->translatedFormat('j F Y') : null,
        ])->withHeaders(self::NO_STORE + ['X-Robots-Tag' => 'noindex, nofollow']);
    }

    /** GET /belajar-yuk/kelas-saya/{slug}/materi/{material}: penampil PDF/video + navigasi. */
    public function show(Request $request, string $slug, int $material): Response
    {
        $course = $this->courseOrFail($slug);
        if ($denied = $this->deny($request, $course)) {
            return $denied;
        }

        $all = $course->materials->values();
        $index = $all->search(fn (CourseMaterial $m) => $m->id === $material);
        abort_if($index === false, 404);
        $item = $all[$index];

        $link = fn (?CourseMaterial $m) => $m ? $this->present($m) + ['url' => route('participant.materials.show', ['slug' => $slug, 'material' => $m->id])] : null;
        $signed = fn (array $extra = []) => URL::temporarySignedRoute(
            'participant.materials.file', now()->addMinutes(self::LINK_MINUTES), ['slug' => $slug, 'material' => $item->id] + $extra,
        );

        return response()->view('belajar-yuk.material-show', [
            'course' => $this->presentCourse($course),
            'material' => $this->present($item),
            'position' => $index + 1,
            'total' => $all->count(),
            'previous' => $link($all[$index - 1] ?? null),
            'next' => $link($all[$index + 1] ?? null),
            'fileAvailable' => self::isSafePath($item->file_path_private) && Storage::disk('local')->exists($item->file_path_private),
            'viewUrl' => $signed(),
            'downloadUrl' => $item->is_downloadable ? $signed(['unduh' => 1]) : null,
            'linkMinutes' => self::LINK_MINUTES,
        ])->withHeaders(self::NO_STORE + ['X-Robots-Tag' => 'noindex, nofollow']);
    }

    /** GET …/materi/{material}/berkas (middleware signed): kirim file dari disk privat. */
    public function file(Request $request, string $slug, int $material): BinaryFileResponse|Response|JsonResponse
    {
        $course = $this->courseOrFail($slug);
        // Tautan bertanda tangan bisa saja dibagikan: hak akses dicek lagi di sini.
        if ($denied = $this->deny($request, $course)) {
            return $denied;
        }

        $item = $course->materials()->whereKey($material)->firstOrFail();
        $path = $item->file_path_private;
        $disk = Storage::disk('local');
        // Hanya file di bawah folder materi/ pada disk privat; jalur aneh (../, absolut) ditolak.
        abort_unless(self::isSafePath($path) && $disk->exists($path), 404, 'File materi belum diunggah.');

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $name = str($item->title)->slug().'.'.$extension;
        $headers = self::NO_STORE + [
            'Content-Type' => self::MIME[$extension] ?? 'application/octet-stream',
            'X-Robots-Tag' => 'noindex, nofollow',
        ];

        // BinaryFileResponse: mendukung Range (video bisa digeser/seek) dan tidak memuat file ke memori.
        // Unduh hanya bila materi boleh diunduh DAN diminta (?unduh=1, ikut ditandatangani); selain itu inline.
        $response = $item->is_downloadable && $request->boolean('unduh')
            ? response()->download($disk->path($path), $name, $headers)
            : response()->file($disk->path($path), $headers + ['Content-Disposition' => 'inline; filename="'.$name.'"']);

        // BinaryFileResponse bawaannya "public": paksa private agar cache bersama (proxy/CDN) tidak menyimpan materi.
        return $response->setPrivate();
    }

    /** Jenis file materi yang dilayani. */
    private const MIME = ['pdf' => 'application/pdf', 'mp4' => 'video/mp4'];

    public static function isSafePath(string $path): bool
    {
        return str_starts_with($path, 'materi/')
            && ! str_contains($path, '..')
            && ! str_contains($path, '\\')
            && array_key_exists(strtolower(pathinfo($path, PATHINFO_EXTENSION)), self::MIME);
    }

    private function courseOrFail(string $slug): Course
    {
        return Course::where('slug', $slug)->firstOrFail();
    }

    /** null bila boleh; respons 403 "akses berakhir" bila kedaluwarsa; 404 bila bukan peserta kelas. */
    private function deny(Request $request, Course $course): Response|JsonResponse|null
    {
        $decision = Gate::forUser($request->user())->inspect('viewMaterials', $course);
        if ($decision->allowed()) {
            return null;
        }
        abort_unless($decision->code() === 'expired', 404);

        $renewUrl = MockParticipant::renewUrl($course->title);
        if ($request->wantsJson()) {
            return response()->json(['message' => $decision->message(), 'renew_url' => $renewUrl], 403)->withHeaders(self::NO_STORE);
        }

        return response()->view('belajar-yuk.materials-expired', [
            'course' => $this->presentCourse($course),
            'renewUrl' => $renewUrl,
        ], 403)->withHeaders(self::NO_STORE);
    }

    /** Kolom materi yang aman dikirim ke tampilan/JSON (tanpa file_path_private). */
    private function present(CourseMaterial $m): array
    {
        return $m->only(['id', 'title', 'description', 'file_type', 'is_downloadable']);
    }

    private function presentCourse(Course $course): array
    {
        return MockCourses::present($course->only(['slug', 'title', 'category', 'subject', 'level', 'description', 'topics', 'schedule_note', 'price', 'session_duration_minutes']));
    }
}
