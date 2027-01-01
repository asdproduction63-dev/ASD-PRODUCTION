<?php

namespace App\Http\Middleware;

use App\Support\BelajarYukLinks;
use App\Support\MockCourses;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Halaman kelas di website ini dialihkan ke situs Belajar Yuk!! (kelas dan jadwal asli ada di sana).
 * Lepas middleware ini dari routes/web.php untuk membuka kembali halaman kelas lama.
 */
class RedirectToBelajarYukSites
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('courses.private')) {
            return redirect()->away(BelajarYukLinks::NGAJI);
        }

        if ($request->routeIs('courses.show')) {
            $course = MockCourses::find((string) $request->route('slug'));

            return $course ? redirect()->away(BelajarYukLinks::forCategory($course['category'])) : $next($request);
        }

        $category = MockCourses::categoryFromSlug($request->query('kategori'));

        return $category
            ? redirect()->away(BelajarYukLinks::forCategory($category))
            : redirect()->to(route('belajar-yuk').'#kelas');
    }
}
