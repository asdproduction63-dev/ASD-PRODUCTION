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
    <meta property="og:image" content="{{ asset('images/brand/og-image.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon-32.png') }}" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    {{-- Aktifkan animasi reveal sebelum render pertama (tanpa kedipan). Tidak aktif bila pengguna
         memilih "kurangi animasi"; bila JS utama gagal dimuat, konten dimunculkan lagi setelah 2,5 detik. --}}
    <script>
        (function (d) {
            // Pulihkan pilihan "sidebar diciutkan" sebelum render agar tidak berkedip.
            try { if (localStorage.getItem('asd-sidebar-collapsed') === '1') d.classList.add('sidebar-collapsed'); } catch (e) {}
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            d.classList.add('js-motion');
            setTimeout(function () { if (!d.classList.contains('motion-ready')) d.classList.remove('js-motion'); }, 2500);
        })(document.documentElement);
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    @php
        $home = route('home');
        $serviceSlug = request()->route('service')?->slug;
        $nav = [
            ['label' => 'Beranda', 'icon' => 'home', 'href' => $home, 'active' => request()->routeIs('home')],
            ['label' => 'Layanan', 'icon' => 'grid', 'href' => route('services.index'), 'active' => request()->routeIs('services.*') && $serviceSlug !== 'belajar-yuk'],
            ['label' => 'Karya', 'icon' => 'images', 'href' => route('portfolio.index'), 'active' => request()->routeIs('portfolio.index', 'projects.show')],
            ['label' => 'Belajar Yuk!!', 'icon' => 'book', 'href' => route('services.show', 'belajar-yuk').'#jalur', 'active' => $serviceSlug === 'belajar-yuk'],
            ['label' => 'Cerita Brand', 'icon' => 'sparkles', 'href' => route('brand.story'), 'active' => request()->routeIs('brand.story')],
            ['label' => 'Kontak', 'icon' => 'chat', 'href' => $home.'#kontak', 'active' => false],
        ];
    @endphp

    {{-- Bilah progres gulir (di atas area konten) --}}
    <div class="scroll-progress pointer-events-none fixed inset-x-0 top-0 z-[60] h-0.5 bg-gradient-to-r from-brand-red via-[#ec9000] to-brand-yellow lg:left-72 lg:collapsed:left-28" aria-hidden="true"></div>

    <div x-data="{
            open: false,
            desktop: window.matchMedia('(min-width: 1024px)').matches,
            scrolled: false,
            collapsed: document.documentElement.classList.contains('sidebar-collapsed'),
            toggleCollapse() {
                this.collapsed = ! this.collapsed;
                document.documentElement.classList.toggle('sidebar-collapsed', this.collapsed);
                try { localStorage.setItem('asd-sidebar-collapsed', this.collapsed ? '1' : '0'); } catch (e) {}
            },
         }"
         x-init="
            scrolled = scrollY > 8;
            window.matchMedia('(min-width: 1024px)').addEventListener('change', e => { desktop = e.matches; if (desktop) open = false });
            $watch('open', value => document.documentElement.classList.toggle('overflow-hidden', value));
         "
         @scroll.window.throttle.100ms="scrolled = scrollY > 8"
         @keydown.escape.window="open = false">

        {{-- HP & tablet: bilah atas kaca --}}
        <header :class="{ 'shadow-[0_10px_30px_-15px_rgba(0,0,0,0.9)]': scrolled }"
                class="glass-bar sticky top-0 z-40 lg:hidden">
            <div class="flex h-16 items-center justify-between px-4 sm:px-6">
                <a href="{{ $home }}" class="flex items-center gap-2.5" aria-label="ASD Production — Beranda">
                    <x-logo :size="38" />
                    <span class="font-display text-2xl tracking-wide text-brand-red" aria-hidden="true">ASD Production</span>
                </a>
                <button type="button" @click="open = true" :aria-expanded="open" aria-controls="sidebar"
                        class="grid size-11 place-items-center rounded-2xl bg-white/5 text-white ring-1 ring-white/10 transition hover:bg-white/10">
                    <span class="sr-only">Buka menu</span>
                    <x-icon name="menu" />
                </button>
            </div>
        </header>

        {{-- HP & tablet: latar gelap di belakang sidebar yang terbuka --}}
        <div data-open="false" :data-open="open ? 'true' : 'false'" @click="open = false"
             class="pointer-events-none fixed inset-0 z-50 bg-black/55 opacity-0 backdrop-blur-[2px] transition-opacity duration-300 data-[open=true]:pointer-events-auto data-[open=true]:opacity-100 lg:hidden"
             aria-hidden="true"></div>

        {{-- Desktop: cahaya merah–kuning di belakang sidebar supaya efek kacanya terlihat --}}
        <div class="pointer-events-none fixed inset-y-0 left-0 z-0 hidden w-72 overflow-hidden transition-[width] duration-500 lg:block lg:collapsed:w-28" aria-hidden="true">
            <div class="absolute -top-16 -left-24 size-80 rounded-full bg-brand-red/40 blur-3xl"></div>
            <div class="absolute top-1/2 -left-28 size-72 rounded-full bg-[#ec9000]/20 blur-3xl"></div>
            <div class="absolute -bottom-20 left-6 size-64 rounded-full bg-brand-yellow/15 blur-3xl"></div>
        </div>

        {{-- SIDEBAR KACA: tetap di kiri pada desktop; laci geser dari kiri pada HP/tablet --}}
        <aside id="sidebar" aria-label="Navigasi utama"
               data-open="false" :data-open="open ? 'true' : 'false'"
               x-effect="$el.inert = !desktop && !open"
               class="glass-panel fixed top-3 bottom-3 left-3 z-50 flex w-[17rem] flex-col rounded-3xl p-4 transition-[translate,width] duration-500 ease-[cubic-bezier(0.2,0.7,0.2,1)] max-lg:-translate-x-[calc(100%+1.5rem)] max-lg:data-[open=true]:translate-x-0 lg:top-4 lg:bottom-4 lg:left-4 lg:w-64 lg:collapsed:w-20 lg:collapsed:px-3">

            {{-- Desktop: tombol ciutkan / lebarkan di tepi kanan panel --}}
            <button type="button" @click="toggleCollapse()"
                    :aria-expanded="collapsed ? 'false' : 'true'" aria-controls="sidebar"
                    :title="collapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar'"
                    class="glass-panel absolute! top-20 -right-3.5 z-10 hidden size-7 place-items-center rounded-full text-neutral-200 transition hover:scale-110 hover:text-brand-yellow focus-visible:outline-2 focus-visible:outline-brand-yellow lg:grid">
                <span class="sr-only" x-text="collapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar'">Ciutkan sidebar</span>
                <x-icon name="chevron-left" class="size-4 transition-transform duration-500 lg:collapsed:rotate-180" stroke-width="2.4" />
            </button>

            <div class="flex items-center justify-between gap-2 px-1 lg:collapsed:justify-center lg:collapsed:px-0">
                <a href="{{ $home }}" class="flex items-center gap-2.5" aria-label="ASD Production — Beranda">
                    <x-logo :size="44" />
                    <span class="leading-none whitespace-nowrap lg:collapsed:hidden" aria-hidden="true">
                        <span class="block font-display text-2xl tracking-wide text-brand-red">ASD Production</span>
                        <span class="mt-1 block text-[11px] text-neutral-400">by Alif Septiandy David</span>
                    </span>
                </a>
                <button type="button" @click="open = false" class="grid size-9 place-items-center rounded-xl bg-white/5 text-neutral-300 ring-1 ring-white/10 hover:text-white lg:hidden">
                    <span class="sr-only">Tutup menu</span>
                    <x-icon name="close" class="size-5" />
                </button>
            </div>

            <div class="my-4 h-px bg-gradient-to-r from-transparent via-white/15 to-transparent" aria-hidden="true"></div>

            {{-- Saat diciut, overflow dibuat terlihat supaya tooltip nama menu tidak terpotong --}}
            <nav class="-mx-1 flex-1 space-y-1 overflow-y-auto px-1 [scrollbar-width:none] lg:collapsed:overflow-visible">
                <p class="px-3 pb-1 text-[11px] font-semibold tracking-[0.2em] text-neutral-500 uppercase lg:collapsed:sr-only">Menu</p>
                @foreach ($nav as $item)
                    <a href="{{ $item['href'] }}" @click="open = false"
                       @if ($item['active']) aria-current="page" @endif
                       @class([
                           'group relative flex items-center gap-3 rounded-2xl px-2.5 py-2 text-sm font-medium transition duration-300 lg:collapsed:justify-center lg:collapsed:px-0',
                           'glass-pill text-white' => $item['active'],
                           'text-neutral-300 hover:bg-white/[0.06] hover:text-white' => ! $item['active'],
                       ])>
                        <span @class([
                            'grid size-9 shrink-0 place-items-center rounded-xl transition duration-300',
                            'bg-gradient-to-br from-brand-red to-brand-yellow text-ink shadow-[0_6px_20px_-6px] shadow-brand-red/70' => $item['active'],
                            'bg-white/[0.06] text-neutral-300 ring-1 ring-white/10 group-hover:text-brand-yellow group-hover:ring-brand-yellow/40' => ! $item['active'],
                        ])>
                            <x-icon :name="$item['icon']" class="size-[18px]" />
                        </span>
                        <span class="whitespace-nowrap transition-transform duration-300 group-hover:translate-x-0.5 lg:collapsed:sr-only">{{ $item['label'] }}</span>
                        @if ($item['active'])
                            <span class="absolute right-3 size-1.5 rounded-full bg-brand-yellow shadow-[0_0_10px_2px] shadow-brand-yellow/60 lg:collapsed:top-1 lg:collapsed:right-1" aria-hidden="true"></span>
                        @endif
                        {{-- Tooltip nama menu, hanya saat sidebar diciut --}}
                        <span class="glass-tooltip pointer-events-none absolute top-1/2 left-full ml-4 hidden -translate-y-1/2 rounded-xl px-3 py-1.5 text-xs font-semibold whitespace-nowrap text-white lg:collapsed:group-hover:block lg:collapsed:group-focus-visible:block" aria-hidden="true">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Ajakan kontak di bawah sidebar --}}
            <div class="mt-4 rounded-2xl bg-white/[0.05] p-4 ring-1 ring-white/10 lg:collapsed:bg-transparent lg:collapsed:p-0 lg:collapsed:ring-0">
                <p class="font-display text-xl leading-none whitespace-nowrap text-white lg:collapsed:hidden">Punya <span class="text-gradient">proyek?</span></p>
                <p class="mt-1 text-xs whitespace-nowrap text-neutral-400 lg:collapsed:hidden">Konsultasi awal gratis.</p>
                <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener" title="Hubungi Saya lewat WhatsApp"
                   class="btn-primary mt-3 w-full px-4 py-2.5 text-sm lg:collapsed:mx-auto lg:collapsed:mt-0 lg:collapsed:size-12 lg:collapsed:p-0">
                    <x-icon name="whatsapp" class="size-4 shrink-0 lg:collapsed:size-5" />
                    <span class="whitespace-nowrap lg:collapsed:sr-only">Hubungi Saya</span>
                </a>
            </div>
        </aside>
    </div>

    <main class="transition-[padding] duration-500 ease-[cubic-bezier(0.2,0.7,0.2,1)] lg:pl-72 lg:collapsed:pl-28">
        {{ $slot }}
    </main>

    <footer class="border-t border-ink-line transition-[margin] duration-500 lg:ml-72 lg:collapsed:ml-28">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 pt-10 pb-24 sm:px-6 sm:pb-10 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-3">
                <x-logo :size="48" />
                <div>
                    <p class="font-display text-2xl tracking-wide text-brand-red">ASD Production</p>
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
