@props(['title' => null, 'description' => null, 'floatingWhatsapp' => true, 'noindex' => false])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'ASD Production | Alif Septiandy David' }}</title>
    <meta name="description" content="{{ $description ?? 'ASD Production milik Alif Septiandy David: desain grafis, pembuatan website, fotografi, dan kelas Belajar Yuk!!.' }}">
    <meta name="theme-color" content="#0a0a0a">
    @if ($noindex)
        <meta name="robots" content="noindex, nofollow">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ASD Production">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $title ?? 'ASD Production | Alif Septiandy David' }}">
    <meta property="og:description" content="{{ $description ?? 'Desain grafis, pembuatan website, fotografi, dan kelas Belajar Yuk!! oleh Alif Septiandy David.' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/brand/og-image.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon-32.png') }}" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    {{-- Data kontak resmi untuk mesin pencari (Google dsb.) --}}
    {{-- Kunci "@" + "context" sengaja dipisah: Blade menganggap teks @context sebagai direktif. --}}
    <script type="application/ld+json">{!! json_encode([
        '@'.'context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $brand['brand_name'],
        'url' => url('/'),
        'logo' => asset('images/brand/logo@2x.png'),
        'founder' => ['@type' => 'Person', 'name' => $brand['owner_name']],
        'email' => $brand['email'],
        'contactPoint' => [[
            '@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'telephone' => '+'.$brand['whatsapp'],
            'email' => $brand['email'],
            'availableLanguage' => ['id'],
        ]],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    {{-- Aktifkan animasi reveal sebelum render pertama (tanpa kedipan). Tidak aktif bila pengguna
         memilih "kurangi animasi"; bila JS utama gagal dimuat, konten dimunculkan lagi setelah 2,5 detik. --}}
    <script>
        (function (d) {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            d.classList.add('js-motion');
            setTimeout(function () { if (!d.classList.contains('motion-ready')) d.classList.remove('js-motion'); }, 2500);
            // Loader pembuka: sekali per sesi (kunjungan pertama), bukan di setiap pindah halaman.
            try {
                if (!sessionStorage.getItem('asd-intro')) { d.classList.add('has-loader'); sessionStorage.setItem('asd-intro', '1'); }
            } catch (e) {}
        })(document.documentElement);
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    {{-- LOADER PEMBUKA: hanya tampil bila <html> punya kelas has-loader (lihat skrip di <head>), jadi
         tanpa JS, dengan "kurangi animasi", atau pada halaman berikutnya dalam sesi yang sama, tidak muncul. --}}
    <div id="intro-loader" class="intro-loader" aria-hidden="true">
        <div class="intro-loader__inner">
            <div class="intro-loader__mark">
                <svg class="intro-loader__ring" viewBox="0 0 140 140">
                    <defs>
                        <linearGradient id="intro-ring" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#e11d2e"/><stop offset=".5" stop-color="#ec9000"/><stop offset="1" stop-color="#facc15"/>
                        </linearGradient>
                    </defs>
                    <circle cx="70" cy="70" r="66" class="intro-loader__track"/>
                    <circle cx="70" cy="70" r="66" class="intro-loader__arc" stroke="url(#intro-ring)"/>
                </svg>
                <img src="{{ asset('images/brand/logo.webp') }}" srcset="{{ asset('images/brand/logo.webp') }} 1x, {{ asset('images/brand/logo@2x.webp') }} 2x"
                     alt="" width="96" height="96" class="intro-loader__logo" fetchpriority="high">
            </div>
            <p class="intro-loader__word">ASD Production</p>
            <span class="intro-loader__bar"><span></span></span>
        </div>
    </div>
    <script>
        (function (d) {
            if (!d.classList.contains('has-loader')) return;
            // Keluar setelah animasi intro tuntas (bar penuh) DAN halaman selesai dimuat.
            var el = document.getElementById('intro-loader'), wait = 2, done = false;
            function leave() {
                if (done) return; done = true;
                el.classList.add('is-leaving');
                setTimeout(function () { document.dispatchEvent(new Event('intro:done')); }, 350);
                setTimeout(function () { d.classList.remove('has-loader'); el.remove(); }, 1100);
            }
            function step() { if (--wait === 0) setTimeout(leave, 150); }
            el.querySelector('.intro-loader__bar span').addEventListener('animationend', step, { once: true });
            if (document.readyState === 'complete') step(); else window.addEventListener('load', step, { once: true });
            setTimeout(leave, 6000); // pengaman bila ada aset yang sangat lambat
        })(document.documentElement);
    </script>
    @php
        $home = route('home');
        $serviceSlug = request()->route('service')?->slug;
        $nav = [
            ['label' => 'Beranda', 'icon' => 'home', 'href' => $home, 'active' => request()->routeIs('home')],
            ['label' => 'Layanan', 'icon' => 'grid', 'href' => route('services.index'), 'active' => request()->routeIs('services.*') && $serviceSlug !== 'belajar-yuk'],
            ['label' => 'Karya', 'icon' => 'images', 'href' => route('portfolio.index'), 'active' => request()->routeIs('portfolio.index', 'projects.show')],
            ['label' => 'Belajar Yuk!!', 'icon' => 'book', 'href' => route('belajar-yuk'), 'active' => $serviceSlug === 'belajar-yuk' || request()->routeIs('belajar-yuk', 'courses.*', 'participant.*')],
            ['label' => 'Cerita Brand', 'icon' => 'quote', 'href' => route('brand.story'), 'active' => request()->routeIs('brand.story')],
            ['label' => 'Kontak', 'icon' => 'chat', 'href' => route('contact'), 'active' => request()->routeIs('contact')],
        ];
    @endphp

    {{-- Bilah progres gulir (di atas top bar) --}}
    <div class="scroll-progress pointer-events-none fixed inset-x-0 top-0 z-[60] h-0.5 bg-gradient-to-r from-brand-red via-[#ec9000] to-brand-yellow" aria-hidden="true"></div>

    {{-- TOP BAR KACA: menu sebaris di desktop; di HP/tablet menu terbuka sebagai panel di bawah bar --}}
    <header id="topbar"
            x-data="{
                open: false,
                desktop: window.matchMedia('(min-width: 1024px)').matches,
                scrolled: false,
            }"
            x-init="
                scrolled = scrollY > 8;
                window.matchMedia('(min-width: 1024px)').addEventListener('change', e => { desktop = e.matches; if (desktop) open = false });
                $watch('open', value => document.documentElement.classList.toggle('overflow-hidden', value));
            "
            @scroll.window.throttle.100ms="scrolled = scrollY > 8"
            @keydown.escape.window="open = false"
            :class="{ 'shadow-[0_10px_30px_-15px_rgba(0,0,0,0.9)]': scrolled }"
            class="glass-bar sticky top-0 z-50">
        <div class="relative mx-auto flex h-16 max-w-7xl items-center gap-4 px-4 sm:px-6">
            <a href="{{ $home }}" class="flex min-h-11 shrink-0 items-center gap-2.5" aria-label="ASD Production, ke Beranda">
                <x-logo :size="38" />
                <span class="font-display text-2xl tracking-wide whitespace-nowrap text-brand-red" aria-hidden="true">ASD Production</span>
            </a>

            <button type="button" @click="open = ! open" :aria-expanded="open ? 'true' : 'false'" aria-controls="menu-utama"
                    class="ml-auto grid size-11 place-items-center rounded-2xl bg-white/5 text-white ring-1 ring-white/10 transition hover:bg-white/10 lg:hidden">
                <span class="sr-only" x-text="open ? 'Tutup menu' : 'Buka menu'">Buka menu</span>
                <x-icon name="menu" x-show="! open" />
                <x-icon name="close" x-show="open" x-cloak />
            </button>

            {{-- HP & tablet: latar gelap di bawah panel menu. Absolute (bukan fixed) karena backdrop-filter
                 pada .glass-bar menjadikan header sebagai acuan posisi. --}}
            <div data-open="false" :data-open="open ? 'true' : 'false'" @click="open = false"
                 class="pointer-events-none absolute inset-x-0 top-full h-[100dvh] bg-black/60 opacity-0 transition-opacity duration-300 data-[open=true]:pointer-events-auto data-[open=true]:opacity-100 lg:hidden"
                 aria-hidden="true"></div>

            <div id="menu-utama" data-open="false" :data-open="open ? 'true' : 'false'"
                 x-effect="$el.inert = !desktop && !open"
                 class="max-lg:absolute max-lg:inset-x-0 max-lg:top-full max-lg:max-h-[calc(100dvh-4rem)] max-lg:overflow-y-auto max-lg:border-b max-lg:border-white/10 max-lg:bg-ink/95 max-lg:p-4 max-lg:opacity-0 max-lg:-translate-y-2 max-lg:pointer-events-none max-lg:backdrop-blur-xl max-lg:transition max-lg:duration-300 max-lg:data-[open=true]:pointer-events-auto max-lg:data-[open=true]:translate-y-0 max-lg:data-[open=true]:opacity-100 lg:ml-auto lg:flex lg:items-center lg:gap-3">
                <nav aria-label="Navigasi utama">
                    <ul class="flex flex-col gap-1 lg:flex-row lg:items-center lg:gap-0.5">
                        @foreach ($nav as $item)
                            <li>
                                <a href="{{ $item['href'] }}" @click="open = false"
                                   @if ($item['active']) aria-current="page" @endif
                                   @class([
                                       'group flex min-h-11 items-center gap-3 rounded-2xl px-2.5 py-1.5 text-sm font-medium whitespace-nowrap transition duration-300 lg:gap-2 lg:rounded-full lg:px-3',
                                       'glass-pill text-white' => $item['active'],
                                       'text-neutral-300 hover:bg-white/[0.06] hover:text-white' => ! $item['active'],
                                   ])>
                                    {{-- Ikon: tampil di panel HP dan desktop lebar; di desktop sempit cukup nama menu --}}
                                    <span @class([
                                        'grid size-9 shrink-0 place-items-center rounded-xl transition duration-300 lg:hidden xl:grid xl:size-7 xl:rounded-lg',
                                        'bg-gradient-to-br from-brand-red to-brand-yellow text-ink' => $item['active'],
                                        'bg-white/[0.06] text-neutral-300 ring-1 ring-white/10 group-hover:text-brand-yellow group-hover:ring-brand-yellow/40' => ! $item['active'],
                                    ])>
                                        <x-icon :name="$item['icon']" class="size-[18px] xl:size-4" />
                                    </span>
                                    <span>{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener"
                   class="btn-primary mt-4 w-full px-4 py-2.5 text-sm lg:mt-0 lg:w-auto">
                    <x-icon name="whatsapp" class="size-4 shrink-0" />
                    <span class="whitespace-nowrap">Hubungi Saya</span>
                </a>
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="border-t border-ink-line">
        {{-- Menu yang sama dengan top bar, untuk pengunjung yang sudah menggulir sampai bawah --}}
        <nav aria-label="Menu footer" class="mx-auto max-w-6xl border-b border-ink-line px-4 py-6 sm:px-6">
            <ul class="flex flex-wrap gap-x-6 gap-y-1 text-sm">
                @foreach ($nav as $item)
                    <li>
                        <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif
                           @class([
                               'inline-flex min-h-11 items-center gap-2 font-semibold underline-offset-4 transition hover:text-brand-yellow hover:underline',
                               'text-white' => $item['active'],
                               'text-neutral-400' => ! $item['active'],
                           ])>
                            <x-icon :name="$item['icon']" class="size-4" /> {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 pt-8 pb-24 sm:px-6 sm:pb-10 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-3">
                <x-logo :size="48" />
                <div>
                    <p class="font-display text-2xl tracking-wide text-brand-red">ASD Production</p>
                    <p class="text-sm text-neutral-400">Brand personal Alif Septiandy David</p>
                </div>
            </div>
            <div class="flex flex-col gap-2 text-sm md:items-end">
                <div class="flex flex-wrap gap-x-6 gap-y-2">
                    <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-2 text-neutral-300 underline-offset-4 hover:text-brand-yellow hover:underline">
                        <x-icon name="whatsapp" class="size-4" /> {{ $brand['whatsapp_display'] }} <span class="sr-only">(WhatsApp)</span>
                    </a>
                    <a href="{{ $brand['email_url'] }}" class="inline-flex min-h-11 items-center gap-2 text-neutral-300 underline-offset-4 hover:text-brand-yellow hover:underline">
                        <x-icon name="mail" class="size-4" /> {{ $brand['email'] }}
                    </a>
                </div>
                <ul class="flex flex-wrap gap-x-6">
                    @foreach (['privacy.id' => ['id', 'Kebijakan Privasi'], 'privacy.en' => ['en', 'Privacy Policy']] as $privacyRoute => [$privacyLang, $privacyLabel])
                        <li><a href="{{ route($privacyRoute) }}" lang="{{ $privacyLang }}" @if (request()->routeIs($privacyRoute)) aria-current="page" @endif class="inline-flex min-h-11 items-center text-neutral-300 underline-offset-4 hover:text-brand-yellow hover:underline">{{ $privacyLabel }}</a></li>
                    @endforeach
                </ul>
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
               'fixed right-4 bottom-4 z-40 inline-flex items-center gap-2 rounded-full bg-[#25D366] p-3.5 font-semibold text-ink shadow-lg shadow-black/50 transition hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-yellow sm:right-6 sm:bottom-6 sm:px-5',
               'max-sm:hidden' => $floatingWhatsapp === 'desktop',
           ])
           aria-label="Chat WhatsApp dengan ASD Production">
            <x-icon name="whatsapp" class="size-6" />
            <span class="hidden sm:inline">Chat WhatsApp</span>
        </a>
    @endif
</body>
</html>
