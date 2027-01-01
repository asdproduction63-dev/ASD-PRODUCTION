<?php

namespace App\Support;

use App\Http\Requests\ContactRequest;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/**
 * Kegagalan formulir publik yang bukan kesalahan isian: terlalu banyak kiriman (429) dan sesi
 * keamanan kedaluwarsa (419). Daripada halaman error bawaan yang menghapus semua isian, pengunjung
 * dikembalikan ke formulirnya dengan isian dipulihkan dan pesan yang jelas (session 'form_failure').
 */
class FormFailures
{
    public static function render(Throwable $e, Request $request): ?RedirectResponse
    {
        if (! $request->isMethod('post') || $request->expectsJson()) {
            return null;
        }

        $back = self::formUrl($request);
        if ($back === null) {
            return null;
        }

        $message = match (true) {
            $e instanceof ThrottleRequestsException => sprintf(
                'Terlalu banyak kiriman dalam waktu singkat. Coba lagi dalam %d detik, atau langsung hubungi lewat WhatsApp.',
                max(1, (int) ($e->getHeaders()['Retry-After'] ?? 60)),
            ),
            $e instanceof TokenMismatchException,
            $e instanceof HttpExceptionInterface && $e->getStatusCode() === 419
                => 'Halaman terbuka terlalu lama sehingga sesi keamanannya kedaluwarsa. Isian Anda sudah dipulihkan, silakan kirim ulang.',
            default => null,
        };

        if ($message === null) {
            return null;
        }

        // Tombol Keluar dari halaman yang terlalu lama terbuka: tidak ada isian untuk dipulihkan.
        if ($request->routeIs('participant.logout')) {
            return redirect()->to($back)->with('form_failure', $e instanceof ThrottleRequestsException
                ? 'Terlalu banyak percobaan keluar. Tunggu sebentar lalu coba lagi.'
                : 'Halaman terbuka terlalu lama sehingga sesi keamanannya kedaluwarsa. Tekan Keluar sekali lagi.');
        }

        return redirect()->to($back)
            ->withInput($request->except(['_token', 'website', 'password']))
            ->with('form_failure', $message);
    }

    /** Halaman + bagian formulir untuk tiap rute kiriman formulir publik. */
    private static function formUrl(Request $request): ?string
    {
        $route = $request->route();

        return match ($route?->getName()) {
            'contact.store' => ContactRequest::backToForm(),
            'courses.register' => route('courses.show', $route->parameter('slug')).'#daftar',
            'courses.private.store' => route('courses.private').'#ajukan',
            'participant.login.store' => route('participant.login'),
            'participant.logout' => self::sameHostReferer($request) ?? route('belajar-yuk'),
            default => null,
        };
    }

    private static function sameHostReferer(Request $request): ?string
    {
        $referer = $request->headers->get('referer');

        return $referer && parse_url($referer, PHP_URL_HOST) === $request->getHost() ? $referer : null;
    }
}
