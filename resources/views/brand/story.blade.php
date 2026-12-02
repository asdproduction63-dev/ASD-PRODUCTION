<x-layouts.app
    title="Cerita Brand | ASD Production"
    description="Filosofi logo, tipografi Bebas Neue, dan warna merah–kuning ASD Production, serta dua sahabat di balik brand.">

    {{-- Cahaya sorot merah–kuning yang mengikuti kursor (diatur resources/js/motion.js).
         Tujuan: halaman ini bercerita tentang warna brand, jadi warnanya ikut "hadir" di layar.
         Diam saat kursor diam, dan tidak bergerak sama sekali di perangkat sentuh atau "kurangi animasi". --}}
    <div data-spotlight class="brand-spotlight pointer-events-none fixed inset-0 z-30" aria-hidden="true">
        <span class="spot-amber"></span>
        <span class="spot-red"></span>
    </div>

    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -left-40 size-[28rem] rounded-full bg-brand-red/20 blur-3xl" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-brand-red to-brand-yellow" aria-hidden="true"></div>
        <div class="relative mx-auto grid max-w-6xl items-center gap-10 px-4 py-16 sm:px-6 md:grid-cols-[1.3fr_1fr] md:py-24">
            <div>
                <x-breadcrumb :items="[['label' => 'Cerita Brand']]" />
                <h1 class="mt-4 text-6xl leading-none sm:text-7xl">Cerita di Balik <span class="text-gradient-flow">{{ $story['brand_name'] }}</span></h1>
                <p class="mt-5 max-w-xl text-lg text-neutral-300">{{ $story['tagline'] }}</p>
                <nav aria-label="Isi halaman" class="mt-8 flex flex-wrap gap-2 text-sm">
                    @foreach (['sosok' => 'Sahabat', 'logo' => 'Logo', 'tipografi' => 'Tipografi', 'warna' => 'Warna'] as $id => $label)
                        <a href="#{{ $id }}" class="inline-flex min-h-11 items-center rounded-full border border-ink-line px-4 font-semibold text-neutral-300 transition hover:border-brand-yellow hover:bg-white/5 hover:text-white">{{ $label }}</a>
                    @endforeach
                </nav>
            </div>
            {{-- Logo miring 3D ke arah kursor: titik fokus layar pertama --}}
            <div class="logo-rise mx-auto w-48 sm:w-64 md:w-full md:max-w-xs">
                <div data-tilt="12" class="will-change-transform">
                    <x-logo fluid eager fetchpriority="high" class="drop-shadow-[0_0_40px_rgba(231,0,0,0.35)]" />
                </div>
            </div>
        </div>
    </section>

    {{-- DUA SAHABAT DI BALIK BRAND (teks dari pemilik brand) --}}
    <section id="sosok" class="scroll-mt-20 border-b border-ink-line">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-16 sm:px-6 md:grid-cols-[1fr_1.6fr] md:py-20">
            <div>
                <p class="eyebrow">Di balik brand</p>
                <div class="mt-4 flex items-center gap-4 md:block">
                    {{-- Foto menyusul; sementara logo ASD dalam bingkai lingkaran brand --}}
                    <div class="grid size-20 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-red to-brand-yellow p-1 md:size-40" aria-hidden="true">
                        <div class="grid size-full place-items-center rounded-full bg-ink p-[14%]">
                            <x-logo fluid />
                        </div>
                    </div>
                    <div class="md:mt-5">
                        <h2 class="text-4xl leading-none sm:text-5xl">{{ $story['owner_name'] }}</h2>
                        <p class="mt-2 text-sm text-neutral-400">{{ $story['owner_role'] }}</p>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-5xl leading-none sm:text-6xl">{{ $story['friendship']['title'] }}</h3>
                <p class="mt-5 text-xl leading-relaxed text-white">{{ $story['friendship']['text'] }}</p>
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
    <section id="logo" class="scroll-mt-20 border-b border-ink-line bg-ink-soft/40">
        <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 md:grid-cols-2 md:py-20">
            <div class="relative mx-auto w-full max-w-sm">
                {{-- Logo dengan anotasi unsur bentuknya (nomor sama dengan daftar di sebelahnya) --}}
                <div class="relative rounded-3xl border border-ink-line bg-black px-10 pt-14 pb-12 sm:px-14">
                    <x-logo variant="full" fluid />
                    <span class="absolute top-4 left-4 rounded-full bg-brand-red px-3 py-0.5 font-display text-base tracking-wide text-white">1 · Lingkaran</span>
                    <span class="absolute top-4 right-4 rounded-full bg-brand-yellow px-3 py-0.5 font-display text-base tracking-wide text-ink">2 · ASD simetris</span>
                    <span class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full border border-brand-red bg-black px-3 py-0.5 font-display text-base tracking-wide whitespace-nowrap text-white">4 · Teks merah</span>
                </div>
            </div>
            <div>
                <p class="eyebrow">Filosofi logo</p>
                <h2 class="mt-2 text-5xl leading-none sm:text-6xl">Satu Lingkaran, <span class="text-gradient">Satu Visi</span></h2>
                <p class="mt-5 text-neutral-300">{{ $story['logo_philosophy']['summary'] }}</p>
                <ol class="mt-8 space-y-5">
                    @foreach ($story['logo_philosophy']['points'] as $point)
                        <li class="flex gap-4">
                            <span @class([
                                'grid size-10 shrink-0 place-items-center rounded-full font-display text-xl',
                                'bg-brand-red text-white' => $loop->odd,
                                'bg-brand-yellow text-ink' => $loop->even,
                            ])>{{ $loop->iteration }}</span>
                            <div>
                                <h3 class="font-sans text-lg font-semibold tracking-normal">{{ $point['title'] }}</h3>
                                <p class="mt-1 text-neutral-400">{{ $point['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- TIPOGRAFI --}}
    <section id="tipografi" class="scroll-mt-20 border-b border-ink-line">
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
                        <p class="mt-2 text-sm text-neutral-400">Kelas mengaji &amp; akademik, online atau guru datang ke rumah.</p>
                    </div>
                </figure>

                <div class="flex flex-col gap-6">
                    {{-- Spesimen huruf isi --}}
                    <figure class="rounded-2xl border border-ink-line bg-ink-soft p-6">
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
        </div>
    </section>

    {{-- WARNA --}}
    <section id="warna" class="scroll-mt-20 border-b border-ink-line bg-ink-soft/40">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-20">
            <p class="eyebrow">Warna</p>
            <h2 class="mt-2 text-5xl leading-none sm:text-6xl">Berani &amp; <span class="text-gradient">Kreatif</span></h2>
            <p class="mt-5 max-w-3xl text-neutral-300">{{ $story['color_philosophy']['summary'] }}</p>

            <ul class="mt-10 grid gap-6 sm:grid-cols-3">
                @foreach ($story['color_philosophy']['swatches'] as $swatch)
                    <li class="overflow-hidden rounded-2xl border border-ink-line bg-ink"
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
            <figure class="mt-6 overflow-hidden rounded-2xl border border-ink-line bg-ink">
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
    <section class="border-b border-ink-line bg-black">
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

    {{-- CTA --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-20">
        <div class="rounded-3xl bg-gradient-to-br from-brand-red to-brand-yellow p-px">
            <div class="flex flex-col items-start gap-6 rounded-[calc(1.5rem-1px)] bg-ink p-8 sm:p-12 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-4xl leading-none sm:text-5xl">Sudah kenal, <span class="text-gradient">yuk berkarya bersama</span></h2>
                    <p class="mt-3 text-neutral-300">Lihat hasil kerja ASD Production atau langsung ceritakan kebutuhanmu.</p>
                </div>
                <div class="flex w-full shrink-0 flex-col gap-3 sm:w-auto sm:flex-row">
                    <a href="{{ route('portfolio.index') }}" class="btn-ghost whitespace-nowrap">Lihat Karya</a>
                    <a href="{{ $story['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary whitespace-nowrap">
                        <x-icon name="whatsapp" class="size-5" /> Hubungi Saya
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
