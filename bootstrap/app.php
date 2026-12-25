<?php

use App\Support\FormFailures;
use App\Support\ParticipantSession;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // HTTPS berakhir di proxy hosting (Railway): tanpa ini tautan & aset keluar sebagai http://.
        // X-Forwarded-Host sengaja tidak dipercaya, supaya host di tautan tidak bisa dipalsukan.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO,
        );

        // Belum login → halaman masuk peserta; sudah login → area peserta.
        $middleware->redirectGuestsTo(fn () => route('participant.login'));
        $middleware->redirectUsersTo(fn () => ParticipantSession::homeUrl());
        $middleware->alias(['student' => \App\Http\Middleware\EnsureStudent::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Formulir publik: 429 / 419 → kembali ke formulir dengan isian dipulihkan & pesan jelas.
        $exceptions->render(fn (Throwable $e, Request $request) => FormFailures::render($e, $request));
    })->create();
