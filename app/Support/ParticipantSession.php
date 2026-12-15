<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/** Status sesi peserta yang sedang login (untuk tampilan "Masuk sejak …") dan tujuan setelah login. */
class ParticipantSession
{
    public const LOGIN_AT_KEY = 'participant_login_at';

    public static function start(Request $request): void
    {
        $request->session()->put(self::LOGIN_AT_KEY, now()->toIso8601String());
    }

    /**
     * null bila belum login sebagai peserta; selain itu nama, jam masuk (HH.MM, zona waktu aplikasi)
     * dan batas tidak aktif dari config session.lifetime.
     */
    public static function status(): ?array
    {
        $user = Auth::user();
        if ($user === null || ! $user->isStudent()) {
            return null;
        }

        $since = session(self::LOGIN_AT_KEY);

        return [
            'name' => $user->name,
            'since' => is_string($since) ? Carbon::parse($since)->timezone(config('app.timezone'))->format('H.i') : null,
            'idle_minutes' => (int) config('session.lifetime'),
        ];
    }

    /** Halaman utama peserta setelah login (area Kelas Saya bila sudah terdaftar). */
    public static function homeUrl(): string
    {
        return Route::has('participant.courses') ? route('participant.courses') : route('belajar-yuk');
    }
}
