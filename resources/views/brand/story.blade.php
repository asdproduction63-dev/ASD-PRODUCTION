<x-layouts.app
    title="Cerita Brand | ASD Production"
    description="Filosofi logo, tipografi Bebas Neue, dan warna merah–kuning ASD Production, serta dua sahabat di balik brand.">

    {{-- Latar Vanta NET berwarna logo ASD (resources/js/vanta-net.js): jaring titik dan garis yang
         bereaksi pada gerak kursor, di belakang semua konten. Tanpa JS atau dengan "kurangi animasi",
         yang tampil hanya gradasi statis merah–kuning dari .brand-net. --}}
    <div data-vanta-net class="brand-net pointer-events-none fixed inset-0 -z-10" aria-hidden="true"></div>

    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -left-40 size-[28rem] rounded-full bg-brand-red/20 blur-3xl" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-brand-red to-brand-yellow" aria-hidden="true"></div>
        <div class="relative mx-auto grid max-w-6xl items-center gap-10 px-4 py-16 sm:px-6 md:grid-cols-[1.3fr_1fr] md:py-24">
            <div>
                <x-breadcrumb :items="[['label' => 'Cerita Brand']]" />
                <h1 class="mt-4 text-6xl leading-none sm:text-7xl">Cerita di Balik <span class="text-gradient-flow">{{ $story['brand_name'] }}</span></h1>
                <p class="mt-5 max-w-xl text-lg text-neutral-300">{{ $story['tagline'] }}</p>
            </div>
            {{-- Logo miring 3D ke arah kursor: titik fokus layar pertama --}}
            <div class="logo-rise mx-auto w-48 sm:w-64 md:w-full md:max-w-xs">
                <div data-tilt="12" class="will-change-transform">
                    <x-logo fluid eager fetchpriority="high" class="drop-shadow-[0_0_40px_rgba(231,0,0,0.35)]" />
                </div>
            </div>
        </div>
    </section>

    {{-- NAVIGASI BAGIAN: menempel saat digulir; bagian yang sedang dibaca ikut menyala (scroll-spy) --}}
    <nav aria-label="Bagian halaman Cerita Brand" class="sticky top-16 z-30 border-b border-ink-line bg-ink/85 backdrop-blur-xl"
         x-data="{
            active: null,
            spy() {
                // Selama bilah belum menempel (masih di hero), belum ada bagian yang aktif.
                const stuck = $el.getBoundingClientRect().top <= parseFloat(getComputedStyle($el).top) + 1;
                if (! stuck) { this.active = null; return; }
                // Aktif = bagian terakhir yang bagian atasnya sudah melewati bawah bilah ini.
                const line = $el.getBoundingClientRect().bottom + 24;
                let current = null;
                document.querySelectorAll('[data-cerita-bagian]').forEach(s => { if (s.getBoundingClientRect().top <= line) current = s.id });
                this.active = current;
            },
         }"
         x-init="spy()" @scroll.window.throttle.100ms="spy()">
        <ul class="mx-auto flex max-w-6xl gap-2 overflow-x-auto px-4 py-3 [scrollbar-width:none] sm:px-6 [&::-webkit-scrollbar]:hidden">
            @foreach (['sosok' => 'Sahabat', 'logo' => 'Logo', 'tipografi' => 'Tipografi', 'warna' => 'Warna', 'makna' => 'Makna'] as $id => $label)
                <li class="shrink-0">
                    <a href="#{{ $id }}"
                       :aria-current="active === @js($id) ? 'true' : null"
                       :class="{
                           'glass-pill text-white': active === @js($id),
                           'text-neutral-300 ring-1 ring-ink-line hover:text-white hover:ring-brand-yellow/50': active !== @js($id),
                       }"
                       class="inline-flex min-h-10 items-center rounded-full px-4 text-sm font-semibold text-neutral-300 ring-1 ring-ink-line transition duration-300">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- DUA SAHABAT DI BALIK BRAND (teks dari pemilik brand) --}}
    <section id="sosok" data-cerita-bagian class="scroll-mt-36 border-b border-ink-line">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-16 sm:px-6 md:grid-cols-[1fr_1.6fr] md:py-20">
            {{-- KARTU SOSOK ALIF --}}
            <div>
                <p class="eyebrow">Di balik brand</p>
                <div class="glass-panel relative mt-4 rounded-3xl p-6">
                    <div class="flex items-center gap-4 md:flex-col md:items-start">
                        {{-- Foto Alif bila sudah ada (public/images/brand/alif.webp|jpg); sementara logo ASD --}}
                        <div class="grid size-20 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-red to-brand-yellow p-1 md:size-36">
                            @if ($ownerPhoto)
                                <img src="{{ $ownerPhoto }}" alt="Foto {{ $story['owner_name'] }}" width="288" height="288" loading="lazy" decoding="async"
                                     class="size-full rounded-full bg-ink object-cover">
                            @else
                                <div class="grid size-full place-items-center rounded-full bg-ink p-[14%]" aria-hidden="true">
                                    <x-logo fluid />
                                </div>
                            @endif
                        </div>
                        <div>
                            <h2 class="text-4xl leading-none sm:text-5xl">{{ $story['owner_name'] }}</h2>
                            <p class="mt-2 text-sm text-neutral-400">{{ $story['owner_role'] }}</p>
                        </div>
                    </div>

                    {{-- Inisial nama yang menjadi logo --}}
                    <div class="mt-6 border-t border-white/10 pt-5">
                        <p class="text-xs font-semibold tracking-[0.2em] text-neutral-400 uppercase">Inisial yang menjadi logo</p>
                        <ul class="mt-3 grid grid-cols-3 gap-2" data-no-reveal>
                            @foreach ($story['owner_initials'] as $initial)
                                <li class="rounded-2xl bg-black/40 px-2 py-3 text-center ring-1 ring-white/10">
                                    <span class="block font-display text-4xl leading-none" style="color: {{ $initial['color'] }}" aria-hidden="true">{{ $initial['letter'] }}</span>
                                    <span class="mt-1 block text-xs font-semibold text-neutral-200">{{ $initial['word'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <a href="{{ $ownerWhatsappUrl }}" target="_blank" rel="noopener" class="btn-primary mt-6 w-full text-sm">
                        <x-icon name="whatsapp" class="size-5" /> Ngobrol langsung dengan Alif
                    </a>
                </div>
            </div>
            <div>
                <h3 class="text-5xl leading-none sm:text-6xl">{{ $story['friendship']['title'] }}</h3>
                <p class="mt-5 text-xl leading-relaxed text-white">{{ $story['friendship']['text'] }}</p>
                @if (count($story['owner_bio']))
                    <div class="mt-6 space-y-4 text-lg leading-relaxed text-neutral-300">
                        @foreach ($story['owner_bio'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                @endif
                @if (count($services))
                    <ul class="mt-8 flex flex-wrap gap-2" aria-label="Layanan ASD Production">
                        @foreach ($services as $service)
                            <li>
                                <a href="{{ $service['url'] }}" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-ink-soft px-4 text-sm font-semibold text-neutral-200 ring-1 ring-ink-line transition hover:bg-white/5 hover:text-brand-yellow hover:ring-brand-yellow/60">
                                    <x-icon :name="$service['icon']" class="size-4 text-brand-yellow" /> {{ $service['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>

    {{-- FILOSOFI LOGO --}}
    <section id="logo" data-cerita-bagian class="scroll-mt-36 border-b border-ink-line bg-ink-soft/40">
        {{--
            Anatomi logo interaktif: mengarahkan/memilih poin filosofi menyorot bagian logo yang dimaksud.
            Saat dibiarkan, sorotan berpindah otomatis 1→4 selama bagian ini terlihat (berhenti bila
            pengunjung berinteraksi atau memilih "kurangi animasi").
            Koordinat SVG = piksel logo-full (1200×1054): lingkaran pusat (581, 379) r 370, tulisan y 877–1044.
        --}}
        <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 md:grid-cols-2 md:py-20"
             x-data="{
                active: null,
                touched: false,
                timer: null,
                pick(n) { this.touched = true; this.stop(); this.active = n; },
                toggle(n) { this.pick(this.active === n ? null : n); },
                tour() {
                    if (this.touched || this.timer || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    this.timer = setInterval(() => { this.active = this.active === null || this.active >= 4 ? 1 : this.active + 1 }, 2600);
                },
                stop() { clearInterval(this.timer); this.timer = null; },
             }"
             x-init="
                if ('IntersectionObserver' in window) {
                    new IntersectionObserver(([e]) => { e.isIntersecting ? tour() : (stop(), touched || (active = null)) }, { threshold: 0.4 }).observe($el);
                }
             ">
            <figure class="relative mx-auto w-full max-w-sm">
                <div class="relative rounded-3xl border border-ink-line bg-black px-10 pt-14 pb-12 sm:px-14">
                    <div class="relative">
                        <x-logo variant="full" fluid />

                        <svg viewBox="0 0 1200 1054" class="pointer-events-none absolute inset-0 size-full overflow-visible" aria-hidden="true">
                            <defs>
                                <mask id="logo-focus-circle"><rect x="-200" y="-200" width="1600" height="1454" fill="white"/><circle cx="581" cy="379" r="384" fill="black"/></mask>
                                <mask id="logo-focus-text"><rect x="-200" y="-200" width="1600" height="1454" fill="white"/><rect x="-10" y="860" width="1220" height="200" rx="40" fill="black"/></mask>
                                <linearGradient id="logo-ring" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#E70000"/><stop offset=".6" stop-color="#EC9000"/><stop offset="1" stop-color="#D4C800"/>
                                </linearGradient>
                            </defs>

                            {{-- Peredup bagian yang tidak sedang dibahas --}}
                            <rect x="-200" y="-200" width="1600" height="1454" fill="#000" class="transition-opacity duration-500"
                                  :mask="active === 4 ? 'url(#logo-focus-text)' : 'url(#logo-focus-circle)'"
                                  :style="{ opacity: active ? 0.72 : 0 }"/>

                            {{-- 1 · Lingkaran: cincin bercahaya yang tergambar mengelilingi logo --}}
                            <circle cx="581" cy="379" r="396" fill="none" stroke="url(#logo-ring)" stroke-width="12" stroke-linecap="round"
                                    pathLength="100" stroke-dasharray="100" transform="rotate(-90 581 379)"
                                    style="transition: stroke-dashoffset 1.2s cubic-bezier(.2,.7,.2,1), opacity .4s; filter: drop-shadow(0 0 18px rgb(231 0 0 / .8))"
                                    :style="{ strokeDashoffset: active === 1 ? 0 : 100, opacity: active === 1 ? 1 : 0 }"/>

                            {{-- 2 · Simetris: sumbu tengah yang membelah huruf S --}}
                            <g class="transition-opacity duration-500" :style="{ opacity: active === 2 ? 1 : 0 }">
                                <line x1="581" y1="-30" x2="581" y2="790" stroke="#FACC15" stroke-width="6" stroke-dasharray="22 16"/>
                                <path d="M480 -30h-60M682 -30h60" stroke="#FACC15" stroke-width="6" stroke-linecap="round"/>
                                <path d="M440 -52l-22 22 22 22M722 -52l22 22-22 22" fill="none" stroke="#FACC15" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>

                            {{-- 3 · Menyatu: seluruh lingkaran disorot berdenyut --}}
                            <circle cx="581" cy="379" r="384" fill="none" stroke="#FFFFFF" stroke-opacity=".55" stroke-width="5"
                                    class="transition-opacity duration-500" :class="active === 3 && 'animate-pulse'"
                                    :style="{ opacity: active === 3 ? 1 : 0 }"/>

                            {{-- 4 · Teks merah: bingkai pada tulisan ASD PRODUCTION --}}
                            <rect x="-10" y="860" width="1220" height="200" rx="40" fill="none" stroke="#E70000" stroke-width="7"
                                  class="transition-opacity duration-500" :style="{ opacity: active === 4 ? 1 : 0 }"
                                  style="filter: drop-shadow(0 0 14px rgb(231 0 0 / .7))"/>
                        </svg>
                    </div>

                    {{-- Label bagian logo (bisa diklik; nomor sama dengan daftar di sebelahnya) --}}
                    @foreach ([
                        1 => ['Lingkaran', 'top-4 left-4 bg-brand-red text-white'],
                        2 => ['ASD simetris', 'top-4 right-4 bg-brand-yellow text-ink'],
                        4 => ['Teks merah', 'bottom-4 left-1/2 -translate-x-1/2 border border-brand-red bg-black text-white whitespace-nowrap'],
                    ] as $n => [$label, $classes])
                        <button type="button" @click="toggle({{ $n }})" @mouseenter="pick({{ $n }})"
                                :aria-pressed="active === {{ $n }} ? 'true' : 'false'"
                                class="absolute rounded-full px-3 py-0.5 font-display text-base tracking-wide transition duration-300 hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-yellow {{ $classes }}"
                                :class="{ 'ring-2 ring-white/80 scale-105': active === {{ $n }}, 'opacity-60': active && active !== {{ $n }} }">
                            {{ $n }} · {{ $label }}
                        </button>
                    @endforeach
                </div>
                <figcaption class="mt-3 text-center text-xs text-neutral-400">Arahkan atau ketuk poin filosofi untuk melihat bagiannya pada logo.</figcaption>
            </figure>
            <div>
                <p class="eyebrow">Filosofi logo</p>
                <h2 class="mt-2 text-5xl leading-none sm:text-6xl">Satu Lingkaran, <span class="text-gradient">Satu Visi</span></h2>
                <p class="mt-5 text-neutral-300">{{ $story['logo_philosophy']['summary'] }}</p>
                <ol class="mt-8 space-y-2">
                    @foreach ($story['logo_philosophy']['points'] as $point)
                        {{-- Sengaja bentuk blok, bukan bentuk sebaris: file ini juga punya blok PHP lain,
                             dan Blade salah memasangkan bentuk sebaris dengan penutup blok lain. --}}
                        @php $n = $loop->iteration; @endphp
                        <li @mouseenter="pick({{ $n }})" @focusin="pick({{ $n }})"
                            class="relative -mx-3 rounded-2xl px-3 py-3 transition duration-300"
                            :class="active === {{ $n }} ? 'glass-pill' : (active ? 'opacity-55' : '')">
                            <button type="button" @click="toggle({{ $n }})"
                                    :aria-pressed="active === {{ $n }} ? 'true' : 'false'"
                                    class="flex w-full gap-4 text-left focus-visible:outline-none">
                                <span @class([
                                    'grid size-10 shrink-0 place-items-center rounded-full font-display text-xl transition duration-300',
                                    'bg-brand-red text-white' => $n % 2 === 1,
                                    'bg-brand-yellow text-ink' => $n % 2 === 0,
                                ]) :class="active === {{ $n }} && 'scale-110 shadow-[0_0_24px_-4px] shadow-brand-red'">{{ $n }}</span>
                                <span>
                                    <span class="block text-lg font-semibold text-white">{{ $point['title'] }}</span>
                                    <span class="mt-1 block text-neutral-400">{{ $point['text'] }}</span>
                                </span>
                            </button>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- TIPOGRAFI --}}
    <section id="tipografi" data-cerita-bagian class="scroll-mt-36 border-b border-ink-line">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-20">
            <p class="eyebrow">Tipografi</p>
            <h2 class="mt-2 text-5xl leading-none sm:text-6xl">Tegas &amp; <span class="text-gradient">Profesional</span></h2>
            <p class="mt-5 max-w-3xl text-neutral-300">{{ $story['typography_philosophy']['summary'] }}</p>

            <div class="mt-10 grid gap-6 md:grid-cols-[1.4fr_1fr]">
                {{-- Spesimen huruf judul --}}
                <figure class="flex flex-col overflow-hidden rounded-2xl border border-ink-line bg-ink-soft p-6 sm:p-8">
                    <figcaption class="text-sm text-neutral-400">
                        <span class="font-semibold text-white">{{ $story['heading_font'] }}</span>: judul, selalu huruf kapital
                    </figcaption>
                    {{-- Bebas Neue hanya punya huruf kapital, jadi contohnya berupa kata, bukan "Aa" --}}
                    <p class="mt-4 font-display text-[clamp(4rem,12vw,8rem)] leading-[0.85] text-white" aria-hidden="true">Karya <span class="text-gradient">Tegas</span></p>
                    <p class="mt-4 font-display text-2xl tracking-widest break-words text-neutral-300 sm:text-3xl" aria-hidden="true">ABCDEFGHIJKLMNOPQRSTUVWXYZ</p>
                    <p class="font-display text-2xl tracking-widest text-neutral-400 sm:text-3xl" aria-hidden="true">0123456789 !?&amp;</p>

                    {{-- Contoh pemakaian: judul Bebas Neue + teks Inter --}}
                    <div class="mt-8 border-t border-ink-line pt-6 md:mt-auto" aria-hidden="true">
                        <p class="eyebrow">Contoh pemakaian</p>
                        <p class="mt-2 font-display text-4xl leading-none text-white">Belajar <span class="text-gradient">Yuk!!</span></p>
                        <p class="mt-2 font-inter text-sm text-neutral-400">Kelas mengaji &amp; akademik, online atau guru datang ke rumah.</p>
                    </div>
                </figure>

                <div class="flex flex-col gap-6">
                    {{-- Spesimen huruf isi --}}
                    <figure class="font-inter rounded-2xl border border-ink-line bg-ink-soft p-6">
                        <figcaption class="text-sm text-neutral-400"><span class="font-semibold text-white">{{ $story['body_font'] }}</span>: teks isi</figcaption>
                        <p class="mt-3 text-4xl font-semibold text-white" aria-hidden="true">Aa Bb Cc</p>
                        <p class="mt-3 text-sm leading-relaxed text-neutral-300">Teks panjang tetap nyaman dibaca di layar kecil maupun besar, untuk deskripsi layanan, cerita karya, dan materi kelas.</p>
                    </figure>
                    <ul class="grid gap-4 sm:grid-cols-2 md:grid-cols-1">
                        @foreach ($story['typography_philosophy']['points'] as $point)
                            <li class="rounded-2xl border border-ink-line p-5">
                                <h3 class="text-2xl">{{ $point['title'] }}</h3>
                                <p class="mt-1 text-sm text-neutral-400">{{ $point['text'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- COBA HURUF: ketik sendiri dan lihat dalam Bebas Neue --}}
            <div class="mt-6 rounded-2xl border border-ink-line bg-black p-6 sm:p-8" data-reveal
                 x-data="{ text: 'Berani. Kreatif. Tuntas.', size: 88, gradient: true, defaultText: 'Berani. Kreatif. Tuntas.' }">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                    <div class="min-w-0 flex-1">
                        <label for="type-tester" class="text-xs font-semibold tracking-[0.2em] text-neutral-400 uppercase">Coba huruf Bebas Neue</label>
                        <input id="type-tester" type="text" x-model="text" maxlength="60"
                               placeholder="Ketik nama usaha atau slogan kamu"
                               class="mt-2 w-full rounded-2xl bg-white/[0.04] px-4 py-3 text-white ring-1 ring-ink-line outline-none placeholder:text-neutral-500 focus:ring-2 focus:ring-brand-yellow">
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <label class="flex items-center gap-3 text-sm text-neutral-300">
                            <span>Ukuran</span>
                            <input type="range" min="40" max="160" step="4" x-model.number="size" class="w-32 accent-brand-yellow" aria-label="Ukuran huruf">
                            <span class="w-14 font-mono text-xs text-neutral-400" x-text="size + 'px'">88px</span>
                        </label>
                        <div class="flex rounded-full p-1 ring-1 ring-ink-line" role="group" aria-label="Warna huruf">
                            <button type="button" @click="gradient = false" :aria-pressed="(! gradient).toString()"
                                    class="min-h-9 rounded-full px-3 text-xs font-semibold transition" :class="! gradient ? 'bg-white text-ink' : 'text-neutral-300'">Putih</button>
                            <button type="button" @click="gradient = true" :aria-pressed="gradient.toString()"
                                    class="min-h-9 rounded-full px-3 text-xs font-semibold transition" :class="gradient ? 'bg-gradient-to-r from-brand-red to-brand-yellow text-ink' : 'text-neutral-300'">Gradasi</button>
                        </div>
                    </div>
                </div>
                {{-- Pilih salah satu kelas warna saja: text-white (utilities) akan menimpa .text-gradient (components) --}}
                <p class="text-gradient mt-6 overflow-hidden font-display leading-[0.95] break-words"
                   :class="{ 'text-gradient': gradient, 'text-white': ! gradient }"
                   :style="{ fontSize: `clamp(2rem, ${size / 16}rem, 14vw)` }"
                   aria-live="polite"
                   x-text="text.trim() || defaultText">Berani. Kreatif. Tuntas.</p>
            </div>

            {{-- SKALA TIPOGRAFI: ukuran yang benar-benar dipakai di website --}}
            <div class="mt-6 overflow-hidden rounded-2xl border border-ink-line" data-reveal>
                <p class="border-b border-ink-line bg-white/[0.03] px-6 py-3 text-xs font-semibold tracking-[0.2em] text-neutral-400 uppercase">Skala tipografi di website</p>
                <ul class="divide-y divide-ink-line">
                    @foreach ([
                        ['Judul halaman', 'Bebas Neue · 72px', 'font-display text-5xl leading-none text-white sm:text-7xl', 'Cerita Brand'],
                        ['Judul bagian', 'Bebas Neue · 60px', 'font-display text-4xl leading-none text-white sm:text-6xl', 'Satu Lingkaran'],
                        ['Judul kartu', 'Bebas Neue · 30px', 'font-display text-3xl leading-none text-white', 'Desain Grafis'],
                        ['Teks isi', 'Inter · 16px', 'font-inter text-base text-neutral-200', 'Logo, identitas brand, dan materi promosi yang tegas.'],
                        ['Keterangan', 'Inter · 14px', 'font-inter text-sm text-neutral-400', 'Biaya per bulan, jadwal, dan info kecil lainnya.'],
                    ] as [$role, $spec, $classes, $sample])
                        <li class="grid items-baseline gap-2 px-6 py-5 sm:grid-cols-[10rem_1fr]" data-no-reveal>
                            <span>
                                <span class="block text-sm font-semibold text-white">{{ $role }}</span>
                                <span class="block font-mono text-xs text-neutral-400">{{ $spec }}</span>
                            </span>
                            <span class="min-w-0 truncate {{ $classes }}">{{ $sample }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- WARNA --}}
    <section id="warna" data-cerita-bagian class="scroll-mt-36 border-b border-ink-line bg-ink-soft/40">
        @php
            // Kunci warna untuk panel "Warna di dalam logo"
            $colorKey = fn (string $name) => strtolower($name);
            $colorNotes = [
                'merah' => 'Merah mengisi huruf A, D, dan tulisan ASD PRODUCTION.',
                'kuning' => 'Kuning ke oranye ada pada huruf S di tengah, inti dari logo.',
                'hitam' => 'Latar gelap memberi ruang, membuat merah dan kuning tampil menonjol.',
                'gradasi' => 'Setiap huruf bergradasi: merah gelap ke merah terang pada A dan D, kuning ke oranye pada S.',
            ];
        @endphp
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-20"
             x-data="{
                color: null,
                touched: false,
                timer: null,
                order: ['merah', 'kuning', 'hitam', 'gradasi'],
                pick(c) { this.touched = true; clearInterval(this.timer); this.timer = null; this.color = c; },
                tour() {
                    if (this.touched || this.timer || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    this.timer = setInterval(() => { const i = this.order.indexOf(this.color); this.color = this.order[(i + 1) % this.order.length] }, 2800);
                },
             }"
             x-init="
                if ('IntersectionObserver' in window) {
                    new IntersectionObserver(([e]) => { e.isIntersecting ? tour() : (clearInterval(timer), timer = null) }, { threshold: 0.3 }).observe($el);
                }
             ">
            <p class="eyebrow">Warna</p>
            <h2 class="mt-2 text-5xl leading-none sm:text-6xl">Berani &amp; <span class="text-gradient">Kreatif</span></h2>
            <p class="mt-5 max-w-3xl text-neutral-300">{{ $story['color_philosophy']['summary'] }}</p>

            {{-- WARNA DI DALAM LOGO: menunjukkan letak tiap warna (koordinat = piksel logo-full 1200×1054) --}}
            <div class="mt-10 grid items-center gap-8 rounded-3xl border border-ink-line bg-black p-6 sm:p-8 md:grid-cols-[minmax(0,20rem)_1fr]" data-reveal data-no-reveal>
                <div class="relative mx-auto w-full max-w-[16rem] md:max-w-none">
                    <x-logo variant="full" fluid class="transition-opacity duration-500" ::class="color === 'hitam' && 'opacity-15'" />
                    <svg viewBox="0 0 1200 1054" class="pointer-events-none absolute inset-0 size-full overflow-visible" aria-hidden="true">
                        <defs>
                            <mask id="warna-only-s"><rect x="-50" y="-50" width="1300" height="1154" fill="white"/><rect x="470" y="-10" width="230" height="772" rx="24" fill="black"/></mask>
                        </defs>
                        {{-- Merah: redupkan huruf S --}}
                        <rect x="470" y="-10" width="230" height="772" rx="24" fill="#000" class="transition-opacity duration-500" :style="{ opacity: color === 'merah' ? 0.8 : 0 }"/>
                        {{-- Kuning: redupkan semua kecuali huruf S --}}
                        <rect x="-50" y="-50" width="1300" height="1154" fill="#000" mask="url(#warna-only-s)" class="transition-opacity duration-500" :style="{ opacity: color === 'kuning' ? 0.8 : 0 }"/>
                        {{-- Gradasi: panah arah perpindahan warna pada tiap huruf --}}
                        <g class="transition-opacity duration-500" :style="{ opacity: color === 'gradasi' ? 1 : 0 }" stroke="#fff" stroke-width="10" stroke-linecap="round" stroke-linejoin="round" fill="none">
                            <path d="M232 470h170m-30-28 30 28-30 28"/>
                            <path d="M500 470h170m-30-28 30 28-30 28"/>
                            <path d="M770 470h170m-30-28 30 28-30 28"/>
                        </g>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold tracking-[0.2em] text-neutral-400 uppercase">Warna di dalam logo</p>
                    <div class="mt-3 flex flex-wrap gap-2" role="group" aria-label="Pilih warna untuk melihat letaknya pada logo">
                        @foreach ([['merah', 'Merah', '#E70000'], ['kuning', 'Kuning', '#D4C800'], ['hitam', 'Hitam', '#000000'], ['gradasi', 'Gradasi', null]] as [$key, $label, $hex])
                            <button type="button" @click="pick(@js($key))" @mouseenter="pick(@js($key))"
                                    :aria-pressed="color === @js($key) ? 'true' : 'false'"
                                    class="inline-flex min-h-11 items-center gap-2 rounded-full px-4 text-sm font-semibold ring-1 ring-ink-line transition duration-300 hover:ring-brand-yellow/60"
                                    :class="color === @js($key) ? 'glass-pill text-white' : 'text-neutral-300'">
                                <span class="size-4 rounded-full ring-1 ring-white/30" aria-hidden="true"
                                      style="background: {{ $hex ?? 'linear-gradient(90deg, #9A0000, #E70000, #EC9000, #D4C800)' }}"></span>
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-5 min-h-[3.5rem] text-lg text-white" aria-live="polite">
                        <span x-show="! color">Pilih warna untuk melihat letaknya pada logo.</span>
                        @foreach ($colorNotes as $key => $note)
                            <span x-show="color === @js($key)" x-cloak>{{ $note }}</span>
                        @endforeach
                    </p>
                </div>
            </div>

            <ul class="mt-6 grid gap-6 sm:grid-cols-3">
                @foreach ($story['color_philosophy']['swatches'] as $swatch)
                    <li class="overflow-hidden rounded-2xl border border-ink-line bg-ink transition duration-300"
                        @mouseenter="pick(@js($colorKey($swatch['name'])))"
                        :class="color === @js($colorKey($swatch['name'])) && 'ring-2 ring-brand-yellow/70 -translate-y-1'"
                        x-data="{
                            state: 'idle',
                            copy(hex) {
                                const done = (s) => { this.state = s; setTimeout(() => this.state = 'idle', 2000) };
                                if (! navigator.clipboard) return done('failed');
                                navigator.clipboard.writeText(hex).then(() => done('copied'), () => done('failed'));
                            },
                        }">
                        {{-- Ring dalam supaya swatch hitam tetap terlihat batasnya di latar gelap --}}
                        <div class="h-32 border-b border-ink-line ring-1 ring-white/10 ring-inset sm:h-40" style="background-color: {{ $swatch['hex'] }}"></div>
                        <div class="p-5">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="text-3xl">{{ $swatch['name'] }}</h3>
                                <button type="button"
                                        class="inline-flex min-h-11 items-center rounded-full border border-ink-line px-3 font-mono text-xs text-neutral-300 transition hover:border-brand-yellow hover:bg-white/5 hover:text-white"
                                        @click="copy(@js($swatch['hex']))"
                                        aria-label="{{ 'Salin kode warna '.$swatch['hex'] }}">
                                    <span x-text="state === 'copied' ? 'Disalin' : (state === 'failed' ? 'Salin manual' : @js($swatch['hex']))">{{ $swatch['hex'] }}</span>
                                </button>
                            </div>
                            {{-- Umumkan hasil salin ke pembaca layar --}}
                            <p class="sr-only" aria-live="polite" x-text="state === 'copied' ? 'Kode warna disalin' : (state === 'failed' ? 'Gagal menyalin, salin kode secara manual' : '')"></p>
                            <p class="mt-2 text-sm text-neutral-400">{{ $swatch['meaning'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>

            {{-- Gradasi merah–kuning, dengan warna yang sama seperti pada logo --}}
            <figure class="mt-6 overflow-hidden rounded-2xl border border-ink-line bg-ink transition duration-300"
                    @mouseenter="pick('gradasi')" :class="color === 'gradasi' && 'ring-2 ring-brand-yellow/70'">
                <div class="h-24 sm:h-28" aria-hidden="true"
                     style="background-image: linear-gradient(to right, {{ implode(', ', $story['color_philosophy']['gradient_stops']) }})"></div>
                <figcaption class="flex flex-col gap-1 p-5 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                    <h3 class="text-3xl">Gradasi Merah–Kuning</h3>
                    <p class="text-sm text-neutral-400 sm:max-w-md sm:text-right">{{ $story['color_philosophy']['gradient'] }}</p>
                </figcaption>
            </figure>
        </div>
    </section>

    {{-- MAKNA KESELURUHAN --}}
    <section id="makna" data-cerita-bagian class="scroll-mt-36 border-b border-ink-line bg-black">
        <figure class="mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 md:py-24">
            <div class="mx-auto w-40 sm:w-52">
                <x-logo variant="full" fluid />
            </div>
            <blockquote class="mt-10 text-xl leading-relaxed text-neutral-200 sm:text-2xl">
                <p>{{ $story['closing'] }}</p>
            </blockquote>
            <figcaption class="eyebrow mt-6">Makna logo secara keseluruhan</figcaption>
        </figure>
    </section>

    {{-- AJAKAN PORTOFOLIO: bukti nyata setelah membaca cerita brand --}}
    @if (count($highlights))
        <section class="border-b border-ink-line">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-20">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="eyebrow">Dari cerita ke karya</p>
                        <h2 class="mt-2 text-5xl leading-none sm:text-6xl">Karya <span class="text-gradient">pilihan</span></h2>
                    </div>
                    <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-yellow transition-all hover:gap-2">
                        Lihat semua karya <x-icon name="arrow-right" class="size-4" />
                    </a>
                </div>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($highlights as $project)
                        <x-project-card :project="['is_featured' => false] + $project" :service-name="$project['service_name']" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- AJAKAN KONTAK --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-20">
        <div class="rounded-3xl bg-gradient-to-br from-brand-red to-brand-yellow p-px">
            {{-- min-w-0: kolom grid boleh menyempit, supaya alamat email panjang tidak melebarkan halaman di HP kecil --}}
            <div class="grid gap-8 rounded-[calc(1.5rem-1px)] bg-ink p-6 sm:p-12 md:grid-cols-[1.2fr_1fr] md:items-center [&>*]:min-w-0" data-no-reveal>
                <div>
                    <h2 class="text-4xl leading-none sm:text-5xl">Sudah kenal, <span class="text-gradient">yuk berkarya bersama</span></h2>
                    <p class="mt-3 text-neutral-300">Ceritakan kebutuhanmu: desain, website, foto, atau kelas belajar. Pilih cara yang paling nyaman.</p>
                </div>
                <ul class="space-y-3">
                    <li>
                        {{-- Nomor tidak boleh terpotong di tengah; di HP kecil turun ke baris sendiri --}}
                        <a href="{{ $story['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary w-full flex-wrap gap-x-2 gap-y-0 px-4 text-center">
                            <span class="inline-flex items-center gap-2"><x-icon name="whatsapp" class="size-5" /> Chat WhatsApp</span>
                            <span class="whitespace-nowrap">· {{ $story['whatsapp_display'] }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ $contactFormUrl }}" class="btn-ghost w-full">
                            <x-icon name="chat" class="size-5" /> Isi formulir kontak
                        </a>
                    </li>
                    <li>
                        <a href="{{ $story['email_url'] }}" class="btn-ghost w-full px-4">
                            <x-icon name="mail" class="size-5 shrink-0" /> <span class="min-w-0 text-sm [overflow-wrap:anywhere] sm:text-base">{!! str_replace('@', '@<wbr>', e($story['email'])) !!}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </section>
</x-layouts.app>
