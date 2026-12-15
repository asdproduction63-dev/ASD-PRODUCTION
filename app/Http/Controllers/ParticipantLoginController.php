<?php

namespace App\Http\Controllers;

use App\Support\MockData;
use App\Support\MockParticipant;
use App\Support\ParticipantSession;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Login peserta Belajar Yuk!! (akun users dengan role "student").
 *
 * - Password dicek dengan Auth::attempt (hash bcrypt/argon dari kolom users.password).
 * - Pembatas percobaan per email+IP (MAX_ATTEMPTS), di samping throttle rute per IP.
 * - Sesi diperbarui setelah login (mencegah session fixation); "Ingat saya" memakai remember token.
 * - Pesan gagal sama untuk email tak terdaftar maupun password salah (tidak membocorkan akun).
 */
class ParticipantLoginController extends Controller
{
    public const MAX_ATTEMPTS = 5;

    /** GET /belajar-yuk/masuk */
    public function show(): View
    {
        return view('belajar-yuk.login', [
            'forgotUrl' => MockData::whatsappUrl(MockData::WHATSAPP, 'Halo Kak Alif, saya peserta Belajar Yuk!! dan lupa password akun saya. Email akun: '),
            // Akun contoh (dibuat DemoParticipantSeeder) hanya ditampilkan di luar produksi.
            'demoAccount' => app()->isProduction() ? null : [
                'email' => MockParticipant::participant()['email'],
                'password' => MockParticipant::DEMO_PASSWORD,
            ],
        ]);
    }

    /** POST /belajar-yuk/masuk */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:190'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar, contoh: nama@email.com.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $key = $this->throttleKey($request);
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            event(new Lockout($request));
            $this->fail($request, sprintf(
                'Terlalu banyak percobaan masuk. Coba lagi dalam %d detik, atau hubungi admin bila lupa password.',
                RateLimiter::availableIn($key),
            ));
        }

        $attempt = ['email' => Str::lower(trim($credentials['email'])), 'password' => $credentials['password'], 'role' => 'student'];
        if (! Auth::attempt($attempt, $request->boolean('remember'))) {
            RateLimiter::hit($key);
            $this->fail($request, 'Email atau password salah. Periksa lagi, atau hubungi admin bila lupa password.');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        ParticipantSession::start($request);

        return redirect()->intended(ParticipantSession::homeUrl())
            ->with('participant_welcome', 'Selamat datang, '.Auth::user()->name.'!');
    }

    /** Kembali ke formulir dengan pesan di kolom email. Password TIDAK pernah dikembalikan. */
    private function fail(Request $request, string $message): never
    {
        throw ValidationException::withMessages(['email' => $message])
            ->redirectTo(route('participant.login'));
    }

    private function throttleKey(Request $request): string
    {
        return 'participant-login|'.Str::transliterate(Str::lower((string) $request->input('email'))).'|'.$request->ip();
    }
}
