@props(['title' => null, 'description' => null, 'floatingWhatsapp' => true])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'ASD Production — Alif Septiandy David' }}</title>
    <meta name="description" content="{{ $description ?? 'ASD Production milik Alif Septiandy David: desain grafis, pembuatan website, fotografi, dan kelas Belajar Yuk!!.' }}">
    <meta name="theme-color" content="#0a0a0a">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ASD Production">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $title ?? 'ASD Production — Alif Septiandy David' }}">
    <meta property="og:description" content="{{ $description ?? 'Desain grafis, pembuatan website, fotografi, dan kelas Belajar Yuk!! oleh Alif Septiandy David.' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    @php
        $home = route('home');
        $nav = [
            ['label' => 'Layanan', 'href' => route('services.index')],
            ['label' => 'Karya', 'href' => route('portfolio.index')],
            ['label' => 'Belajar Yuk!!', 'href' => route('services.show', 'belajar-yuk').'#jalur'],
            ['label' => 'Kontak', 'href' => $home.'#kontak'],
        ];
    @endphp

    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-ink-line/80 bg-ink/85 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <x-logo :size="36" />
                <span class="font-display text-2xl tracking-wider text-white">ASD <span class="text-gradient">Production</span></span>
            </a>

            <div class="hidden items-center gap-8 md:flex">
                <nav class="flex items-center gap-8" aria-label="Navigasi utama">
                    @foreach ($nav as $item)
                        <a href="{{ $item['href'] }}" class="text-sm font-medium text-neutral-300 transition hover:text-brand-yellow">{{ $item['label'] }}</a>
                    @endforeach
                </nav>
                <a href="{{ route('home') }}#kontak" class="btn-primary px-5 py-2 text-sm">Hubungi Saya</a>
            </div>

            <button type="button" class="rounded-md p-2 text-white md:hidden" @click="open = !open" :aria-expanded="open" aria-controls="mobile-nav">
                <span class="sr-only">Buka menu</span>
                <x-icon name="menu" x-show="!open" />
                <x-icon name="close" x-show="open" x-cloak />
            </button>
        </div>

        <nav id="mobile-nav" x-show="open" x-cloak x-transition @click.outside="open = false" class="border-t border-ink-line px-4 pb-4 md:hidden" aria-label="Navigasi seluler">
            @foreach ($nav as $item)
                <a href="{{ $item['href'] }}" @click="open = false" class="block py-3 text-base font-medium text-neutral-200 hover:text-brand-yellow">{{ $item['label'] }}</a>
            @endforeach
            <div class="mt-3 grid grid-cols-2 gap-3">
                <a href="{{ route('home') }}#karya" @click="open = false" class="btn-ghost px-4 py-2.5 text-sm">Portofolio</a>
                <a href="{{ route('home') }}#kontak" @click="open = false" class="btn-primary px-4 py-2.5 text-sm">Hubungi</a>
            </div>
        </nav>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="border-t border-ink-line">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 pt-10 pb-24 sm:px-6 sm:pb-10 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-3">
                <x-logo :size="44" />
                <div>
                    <p class="font-display text-xl tracking-wider text-white">ASD Production</p>
                    <p class="text-sm text-neutral-400">Brand personal Alif Septiandy David</p>
                </div>
            </div>
            <div class="flex flex-col gap-2 text-sm md:items-end">
                <div class="flex flex-wrap gap-x-6 gap-y-2">
                    <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-neutral-300 hover:text-brand-yellow">
                        <x-icon name="whatsapp" class="size-4" /> WhatsApp
                    </a>
                    <a href="{{ $brand['email_url'] }}" class="inline-flex items-center gap-2 text-neutral-300 hover:text-brand-yellow">
                        <x-icon name="mail" class="size-4" /> {{ $brand['email'] }}
                    </a>
                </div>
                <p class="text-neutral-400">&copy; {{ date('Y') }} ASD Production. Seluruh karya dilindungi hak cipta.</p>
            </div>
        </div>
    </footer>

    {{ $after ?? '' }}

    {{--
        Tombol WhatsApp melayang: jalur kontak tercepat dari mana pun di halaman.
        floatingWhatsapp = 'desktop' → disembunyikan di HP (halaman itu punya bilah kontak sendiri).
    --}}
    @if ($floatingWhatsapp)
        <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener"
           @class([
               'fixed right-4 bottom-4 z-50 inline-flex items-center gap-2 rounded-full bg-[#25D366] p-3.5 font-semibold text-ink shadow-lg shadow-black/50 transition hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-yellow sm:right-6 sm:bottom-6 sm:px-5',
               'max-sm:hidden' => $floatingWhatsapp === 'desktop',
           ])
           aria-label="Chat WhatsApp dengan ASD Production">
            <x-icon name="whatsapp" class="size-6" />
            <span class="hidden sm:inline">Chat WhatsApp</span>
        </a>
    @endif
</body>
</html>
