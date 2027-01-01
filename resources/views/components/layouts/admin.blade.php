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
    <header class="sticky top-0 z-40 bg-asd-ink text-white">
        <div class="asd-container flex h-16 items-center justify-between gap-4">
            <a href="{{ route('admin.belajar-yuk') }}" class="flex min-h-11 items-center gap-3">
                <x-logo :size="40" />
                <span class="text-lg font-semibold max-sm:sr-only">ASD Production</span>
                <span class="rounded-[2px] border border-[#8b8e97] px-2 py-0.5 text-[15px] font-semibold">Admin</span>
            </a>
            <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center text-base font-medium underline-offset-4 hover:underline">Lihat situs</a>
        </div>
    </header>
    <p class="bg-asd-yellow px-5 py-2 text-center text-[15px] font-semibold text-asd-ink" role="note">
        Pratinjau admin · data tiruan · belum ada login. Halaman ini tidak tersedia di server produksi.
    </p>
    <main class="asd-container py-10">
        {{ $slot }}
    </main>
</body>
</html>
