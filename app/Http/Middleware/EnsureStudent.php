<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Area belajar hanya untuk akun peserta (role student). Dipasang setelah middleware auth. */
class EnsureStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isStudent(), 403, 'Halaman ini khusus akun peserta Belajar Yuk!!.');

        return $next($request);
    }
}
