@props(['title' => null, 'description' => null, 'floatingWhatsapp' => true, 'noindex' => false, 'closing' => true])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'ASD Production | Alif Septiandy David' }}</title>
    <meta name="description" content="{{ $description ?? 'ASD Production milik Alif Septiandy David: desain grafis, pembuatan website, fotografi, dan kelas Belajar Yuk!!.' }}">
    <meta name="theme-color" content="#121316">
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
                    <circle cx="70" cy="70" r="66" class="intro-loader__track"/>
                    <circle cx="70" cy="70" r="66" class="intro-loader__arc" stroke="#c4121f"/>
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
        $nav = array_values(array_filter([
            ['label' => 'Tentang', 'route' => 'brand.story', 'active' => request()->routeIs('brand.story')],
            ['label' => 'Layanan', 'route' => 'services.index', 'active' => request()->routeIs('services.*') && $serviceSlug !== 'belajar-yuk'],
            ['label' => 'Produk', 'route' => 'products.index', 'active' => request()->routeIs('products.*')],
            ['label' => 'Karya', 'route' => 'portfolio.index', 'active' => request()->routeIs('portfolio.index', 'projects.show')],
            ['label' => 'Belajar Yuk!!', 'route' => 'belajar-yuk', 'active' => $serviceSlug === 'belajar-yuk' || request()->routeIs('belajar-yuk', 'courses.*', 'participant.*')],
            ['label' => 'Blog', 'route' => 'blog.index', 'active' => request()->routeIs('blog.*')],
            ['label' => 'Kontak', 'route' => 'contact', 'active' => request()->routeIs('contact')],
        ], fn ($item) => $item['route'] !== 'blog.index' || App\Support\Articles::visible() !== [])); // Blog muncul setelah ada artikel terbit
    @endphp

    {{-- Bilah progres gulir (di atas top bar) --}}
    <div class="scroll-progress pointer-events-none fixed inset-x-0 top-0 z-[60] h-0.5 bg-asd-red" aria-hidden="true"></div>

    {{-- HEADER: bar kontak hitam (44px) ikut tergulir karena top negatif; bar menu (56px) tetap menempel
         dan berubah menjadi kaca buram setelah halaman digeser (.topbar-glass di app.css).
         Tinggi 56px dipakai bilah sticky di halaman lain (top-14). --}}
    <header id="topbar"
            x-data="{
                open: false,
                scrolled: window.scrollY > 44,
                desktop: window.matchMedia('(min-width: 1001px)').matches,
            }"
            x-init="
                window.matchMedia('(min-width: 1001px)').addEventListener('change', e => { desktop = e.matches; if (desktop) open = false });
                $watch('open', value => document.documentElement.classList.toggle('overflow-hidden', value));
            "
            @keydown.escape.window="open = false"
            @scroll.window.passive="scrolled = window.scrollY > 44"
            class="sticky -top-11 z-50 font-sans text-white">
        <div class="bg-black text-sm text-asd-on-dark">
            <div class="asd-container flex h-11 items-center justify-between gap-6">
                <p class="truncate max-md:hidden">Desain, website, foto, dan kelas belajar</p>
                <div class="flex shrink-0 gap-6 max-md:w-full max-md:justify-between max-md:gap-4">
                    <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center whitespace-nowrap hover:text-white hover:underline">{{ $brand['whatsapp_display'] }}<span class="sr-only"> (WhatsApp)</span></a>
                    <a href="{{ $brand['email_url'] }}" class="inline-flex min-h-11 items-center whitespace-nowrap hover:text-white hover:underline max-[359px]:hidden">{{ $brand['email'] }}</a>
                </div>
            </div>
        </div>

        <div class="topbar-glass relative border-b" data-glass="false" :data-glass="scrolled && ! open ? 'true' : 'false'">
            <div class="asd-container flex h-[55px] items-center gap-4">
                <a href="{{ $home }}" @if (request()->routeIs('home')) aria-current="page" @endif class="flex min-h-11 shrink-0 items-center gap-2.5" aria-label="ASD Production, ke Beranda">
                    <x-logo :size="34" />
                    <span class="text-base font-semibold whitespace-nowrap" aria-hidden="true">ASD Production</span>
                </a>

                <button type="button" @click="open = ! open" :aria-expanded="open ? 'true' : 'false'" aria-controls="menu-utama"
                        class="ml-auto inline-flex min-h-11 items-center rounded-[2px] border border-[#8b8e97] px-3.5 text-[15px] font-semibold hover:border-white min-[1001px]:hidden">
                    <span x-text="open ? 'Tutup' : 'Menu'">Menu</span>
                </button>

                {{-- HP & tablet: latar gelap di bawah panel menu --}}
                <div data-open="false" :data-open="open ? 'true' : 'false'" @click="open = false"
                     class="pointer-events-none absolute inset-x-0 top-full h-[100dvh] bg-black/60 opacity-0 transition-opacity duration-300 data-[open=true]:pointer-events-auto data-[open=true]:opacity-100 min-[1001px]:hidden"
                     aria-hidden="true"></div>

                <div id="menu-utama" data-open="false" :data-open="open ? 'true' : 'false'"
                     x-effect="$el.inert = !desktop && !open"
                     class="max-[1001px]:invisible max-[1001px]:absolute max-[1001px]:inset-x-0 max-[1001px]:top-full max-[1001px]:max-h-[calc(100dvh-100px)] max-[1001px]:overflow-y-auto max-[1001px]:border-b max-[1001px]:border-asd-line-dark max-[1001px]:bg-asd-ink max-[1001px]:px-[clamp(20px,5vw,64px)] max-[1001px]:pt-2 max-[1001px]:pb-6 max-[1001px]:data-[open=true]:visible min-[1001px]:ml-auto min-[1001px]:flex min-[1001px]:items-center min-[1001px]:gap-7">
                    <nav aria-label="Navigasi utama">
                        <ul class="flex flex-col min-[1001px]:flex-row min-[1001px]:items-center min-[1001px]:gap-6">
                            @foreach ($nav as $item)
                                {{-- Kontak hanya di daftar menurun; di laptop diwakili tombol "Mulai Proyek" --}}
                                <li @class(['max-[1001px]:border-b max-[1001px]:border-asd-line-dark', 'min-[1001px]:hidden' => $item['route'] === 'contact'])>
                                    <a href="{{ route($item['route']) }}" @click="open = false"
                                       @if ($item['active']) aria-current="page" @endif
                                       class="group flex min-h-11 items-center text-base font-medium whitespace-nowrap max-[1001px]:min-h-[52px] min-[1001px]:text-[15px]">
                                        <span @class(['border-b-2 py-1', 'border-asd-red' => $item['active'], 'border-transparent group-hover:border-[#8b8e97]' => ! $item['active']])>{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>

                    {{-- Di laptop tombol terlihat 36px, area kliknya tetap 44px (after) --}}
                    <a href="{{ route('contact') }}#kontak" @click="open = false"
                       class="btn-primary whitespace-nowrap max-[1001px]:mt-6 max-[1001px]:w-full min-[1001px]:relative min-[1001px]:min-h-9 min-[1001px]:px-4 min-[1001px]:py-1.5 min-[1001px]:text-[15px] min-[1001px]:after:absolute min-[1001px]:after:-inset-y-1 min-[1001px]:after:inset-x-0 min-[1001px]:after:content-['']">Mulai Proyek</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}

        @if ($closing)
            <x-closing-cta />
        @endif
    </main>

    <footer class="border-t border-asd-line-dark bg-black font-sans text-asd-on-dark">
        @php($footerLink = 'inline-flex min-h-11 items-center text-base font-medium underline-offset-4 hover:text-white hover:underline')
        <div class="asd-container grid grid-cols-[repeat(auto-fit,minmax(min(220px,100%),1fr))] gap-x-12 gap-y-10 py-16">
            <div>
                <div class="flex items-center gap-3">
                    <x-logo :size="44" />
                    <p class="text-lg font-semibold text-white">ASD Production</p>
                </div>
                <p class="mt-4 max-w-[30ch] text-base leading-[1.6]">{{ $brand['tagline'] }}</p>
            </div>
            <nav aria-label="Menu footer">
                <p class="text-base font-semibold text-white">Jelajahi</p>
                <ul class="mt-2">
                    <li><a href="{{ $home }}" @if (request()->routeIs('home')) aria-current="page" @endif class="{{ $footerLink }}">Beranda</a></li>
                    @foreach ($nav as $item)
                        <li><a href="{{ route($item['route']) }}" @if ($item['active']) aria-current="page" @endif class="{{ $footerLink }}{{ $item['active'] ? ' text-white' : '' }}">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
            @if ($footerServices->isNotEmpty())
                <nav aria-label="Layanan di footer">
                    <p class="text-base font-semibold text-white">Layanan</p>
                    <ul class="mt-2">
                        @foreach ($footerServices as $slug => $name)
                            <li><a href="{{ route('services.show', $slug) }}" class="{{ $footerLink }}">{{ $name }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
            <div>
                <p class="text-base font-semibold text-white">Hubungi</p>
                <ul class="mt-2">
                    <li><a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener" class="{{ $footerLink }}">{{ $brand['whatsapp_display'] }}<span class="sr-only"> (WhatsApp)</span></a></li>
                    <li><a href="{{ $brand['email_url'] }}" class="{{ $footerLink }} break-all">{{ $brand['email'] }}</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-asd-line-dark">
            <div class="asd-container flex flex-wrap items-center justify-between gap-x-8 gap-y-2 pt-4 pb-24 text-sm">
                <p>&copy; {{ date('Y') }} ASD Production. Seluruh karya dilindungi hak cipta.</p>
                <ul class="flex flex-wrap gap-x-6">
                    @foreach (['privacy.id' => ['id', 'Kebijakan Privasi'], 'privacy.en' => ['en', 'Privacy Policy']] as $privacyRoute => [$privacyLang, $privacyLabel])
                        <li><a href="{{ route($privacyRoute) }}" lang="{{ $privacyLang }}" @if (request()->routeIs($privacyRoute)) aria-current="page" @endif class="inline-flex min-h-11 items-center underline-offset-4 hover:text-white hover:underline">{{ $privacyLabel }}</a></li>
                    @endforeach
                </ul>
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
               'fixed right-4 bottom-4 z-40 inline-flex items-center gap-2 rounded-[2px] bg-[#25D366] p-3.5 font-semibold text-asd-ink transition-colors hover:bg-white sm:right-6 sm:bottom-6 sm:px-5',
               'max-sm:hidden' => $floatingWhatsapp === 'desktop',
           ])
           aria-label="Chat WhatsApp dengan ASD Production">
            <x-icon name="whatsapp" class="size-6" />
            <span class="hidden sm:inline">Chat WhatsApp</span>
        </a>
    @endif
</body>
</html>
