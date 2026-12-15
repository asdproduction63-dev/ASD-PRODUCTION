@props(['title' => 'Panel Admin'])
{{-- Tata letak panel admin (pratinjau). Tidak untuk diindeks mesin pencari. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | Admin ASD Production</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    <header class="glass-bar sticky top-0 z-40">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6">
            <a href="{{ route('admin.belajar-yuk') }}" class="flex items-center gap-2.5">
                <x-logo :size="34" />
                <span class="font-display text-xl tracking-wide text-brand-red">ASD Production</span>
                <span class="rounded-full bg-white/10 px-2 py-0.5 text-xs font-semibold text-white">Admin</span>
            </a>
            <a href="{{ route('home') }}" class="text-sm font-semibold text-neutral-300 hover:text-brand-yellow">Lihat situs ↗</a>
        </div>
        <div class="border-t border-brand-yellow/30 bg-brand-yellow/10 px-4 py-2 text-center text-xs font-semibold text-yellow-100 sm:px-6" role="note">
            Pratinjau admin · data tiruan · belum ada login. Halaman ini tidak tersedia di server produksi.
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 md:py-10">
        {{ $slot }}
    </main>
</body>
</html>
