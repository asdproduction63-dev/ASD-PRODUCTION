<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * POST /belajar-yuk/keluar: keluar dari akun peserta.
 * Hanya lewat POST + token CSRF (tautan GET tidak bisa memaksa orang keluar). Sesi dihapus dan
 * token CSRF diganti agar sesi lama tidak bisa dipakai ulang, lalu kembali ke halaman masuk.
 * Auth::logout juga mengganti remember_token (cookie "Ingat saya" di perangkat lain tidak berlaku)
 * dan menghapus cookie-nya. Aman dipanggil walau sesi sudah berakhir.
 */
class ParticipantLogoutController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('participant.login')
            ->with('logout_notice', 'Kamu sudah keluar dari area belajar. Sampai jumpa di kelas berikutnya!')
            ->withHeaders(['Cache-Control' => 'no-store']);
    }
}
