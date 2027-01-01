<x-layouts.app
    title="Belajar Yuk!! | Kelas Mengaji & Akademik | ASD Production"
    description="Belajar Yuk!! dari ASD Production: kelas online agama & Al-Qur'an serta akademik, atau kelas private dengan guru datang ke rumah siswa.">

    {{-- Tautan kelas menuju situs Belajar Yuk!! yang sudah tayang (App\Support\BelajarYukLinks) --}}
    <x-page-opener learn :crumbs="[['label' => 'Belajar Yuk!!']]"
        heading="Belajar mengaji dan pelajaran sekolah, dari rumah"
        lead="Ikuti kelas online berkelompok, atau minta guru datang langsung ke rumah siswa.">
        <a href="#kelas" class="btn-dark">Pilih kelas</a>
        <a href="{{ $ngajiUrl }}" target="_blank" rel="noopener" class="btn-light">Minta guru ke rumah</a>
        <x-slot:below>
            <a href="{{ $akademikUrl }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-2 text-base font-semibold underline underline-offset-4 hover:no-underline">Sudah jadi peserta? Masuk area belajar</a>
        </x-slot:below>
        <x-slot:media>
            <x-protected-image class="aspect-[4/3] rounded-[6px] [&_img]:object-top" eager :width="1200" :height="900"
                src="images/projects/belajaryuk-akademik/beranda.jpg" alt="Beranda BelajarYuk!! Akademik" />
        </x-slot:media>
    </x-page-opener>

    {{-- DUA SITUS: kelas, jadwal, dan pendaftaran ada di situs masing-masing --}}
    <section id="kelas" class="learn-sky relative isolate scroll-mt-14 overflow-hidden py-24 text-asd-ink sm:pb-40">
        {{-- Logo kedua situs mengambang di latar (hiasan; diam bila pengguna mengurangi gerak) --}}
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            @foreach ([
                // [gambar, lebar asli, tinggi asli, posisi & ukuran, kemiringan, durasi, jeda]
                ['belajaryuk-agama-ikon.webp', 224, 224, 'top-[2%] right-[6%] w-14 min-[1001px]:top-[9%] min-[1001px]:right-[9%] min-[1001px]:w-28', '10deg', '7s', '0s'],
                ['belajaryuk-akademik-ikon.webp', 224, 224, 'hidden min-[1280px]:block top-[16%] right-[27%] w-20', '-12deg', '8s', '-3s'],
                ['belajaryuk-akademik-terang.webp', 480, 131, 'hidden min-[1001px]:block top-[6%] left-[38%] w-52', '-8deg', '9s', '-5s'],
                ['belajaryuk-akademik-ikon.webp', 224, 224, 'hidden min-[1001px]:block top-[46%] -left-8 w-28', '-14deg', '8.5s', '-2s'],
                ['belajaryuk-agama-ikon.webp', 224, 224, 'hidden min-[1001px]:block top-[58%] -right-9 w-32', '16deg', '7.5s', '-4s'],
                ['belajaryuk-akademik-terang.webp', 480, 131, 'bottom-[1.2%] left-[6%] w-36 sm:bottom-[5%] sm:left-[12%] sm:w-60', '-6deg', '9s', '-1s'],
                ['belajaryuk-agama-ikon.webp', 224, 224, 'hidden sm:block bottom-[4%] left-[47%] w-20', '8deg', '7s', '-6s'],
                ['belajaryuk-akademik-ikon.webp', 224, 224, 'bottom-[1%] right-[26%] w-12 sm:bottom-[5%] sm:right-[16%] sm:w-24', '12deg', '8s', '-3.5s'],
            ] as [$file, $w, $h, $place, $tilt, $duration, $delay])
                <img src="{{ asset('images/brand/'.$file) }}" alt="" width="{{ $w }}" height="{{ $h }}" loading="lazy" decoding="async"
                     class="learn-float absolute h-auto {{ $place }}" style="--tilt: {{ $tilt }}; --float-time: {{ $duration }}; --float-delay: {{ $delay }}">
            @endforeach
        </div>
        <div class="asd-container">
            <h2 class="asd-heading-section">Pilih kelas</h2>
            <p class="max-w-[36em] pt-4 pb-10 text-lg leading-[1.6] text-asd-ink/80">Daftar kelas, jadwal terbaru, dan pendaftaran ada di situs masing-masing.</p>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] gap-6">
                @foreach ($sites as $site)
                    <article class="relative isolate flex flex-col overflow-hidden rounded-[4px] p-[clamp(24px,3.5vw,44px)] text-white" style="background-color: {{ $site['color'] }}">
                        {{-- Logo situs yang sama, diperbesar dan samar, sebagai latar --}}
                        <img src="{{ asset($site['logo']['src']) }}" alt="" width="{{ $site['logo']['width'] }}" height="{{ $site['logo']['height'] }}" loading="lazy" decoding="async"
                             class="pointer-events-none absolute -right-[22%] -bottom-[6%] -z-10 w-[115%] max-w-none -rotate-12 opacity-10">
                        <img src="{{ asset($site['logo']['src']) }}" alt="Logo Belajar Yuk!! {{ $site['title'] }}" width="{{ $site['logo']['width'] }}" height="{{ $site['logo']['height'] }}" loading="lazy" decoding="async"
                             class="mb-7 h-[76px] w-[280px] max-w-full object-contain object-left">
                        <h3 class="asd-heading-card text-[30px]!">{{ $site['title'] }}</h3>
                        <p class="pt-2.5 pb-7 text-lg leading-[1.6] text-white/90">{{ $site['text'] }}</p>
                        <div class="mt-auto flex flex-wrap gap-3">
                            <a href="{{ $site['url'] }}" target="_blank" rel="noopener" class="btn-light">Lihat kelas <span class="sr-only">{{ $site['title'] }}</span></a>
                            <a href="{{ $site['schedule_url'] }}" target="_blank" rel="noopener" class="btn-ghost border-white/70!">Lihat jadwal <span class="sr-only">{{ $site['title'] }}</span></a>
                        </div>
                        <x-course-price :price="null" :ask="$site['ask']" class="pt-4" />
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ALUR --}}
    <section id="mulai" class="asd-section scroll-mt-14 bg-white text-asd-ink">
        <div class="asd-container">
            <h2 class="asd-heading-section mb-10">Cara mulai belajar</h2>
            <ol class="grid grid-cols-[repeat(auto-fit,minmax(min(240px,100%),1fr))] gap-8">
                @foreach ($process as $step)
                    <li class="border-t-[3px] border-asd-yellow pt-[18px]">
                        <h3 class="asd-heading-item">{{ $loop->iteration }}. {{ $step['title'] }}</h3>
                        <p class="pt-2 text-[17px] leading-[1.6] text-asd-muted">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- BUKU NGAJI --}}
    <section id="alat" class="asd-section scroll-mt-14 bg-asd-mist text-asd-ink">
        <div class="asd-container grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] items-center gap-x-[72px] gap-y-9">
            <x-protected-image class="aspect-[16/10] rounded-[4px] border border-asd-line [&_img]:object-left-top"
                src="images/projects/buku-ngaji/rekap-pertemuan.jpg" alt="Rekap pertemuan Buku Ngaji Digital" />
            <div>
                <h2 class="asd-heading-section">Perkembangan mengaji tercatat</h2>
                <p class="py-4 text-lg leading-[1.6] text-asd-muted">Guru mencatat bacaan, hafalan, dan tajwid di Buku Ngaji Digital. Rekapnya tersusun sendiri setiap pekan dan bulan.</p>
                <x-arrow-link :href="route('products.index').'#buku-ngaji-digital'">Tentang Buku Ngaji Digital</x-arrow-link>
            </div>
        </div>
    </section>

    {{-- TANYA JAWAB --}}
    <section id="tanya" class="asd-section scroll-mt-14 bg-white text-asd-ink">
        <div @class(['asd-container grid items-start gap-x-[72px] gap-y-12', 'lg:grid-cols-[1.4fr_1fr]' => count($faqs)])>
            @if (count($faqs))
                <div>
                    <h2 class="asd-heading-section mb-8">Sering ditanyakan</h2>
                    <x-faq-list :items="$faqs" />
                </div>
            @endif
            <div class="flex flex-col items-start">
                <h2 class="asd-heading-section">Masih bingung?</h2>
                <p class="py-5 text-lg leading-[1.6] text-asd-muted">Ceritakan kebutuhan belajar siswa, nanti dibantu memilih kelas yang pas.</p>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary mb-3">
                    <x-icon name="whatsapp" class="size-5" /> Tanya lewat WhatsApp
                </a>
                <x-arrow-link :href="route('services.show', 'belajar-yuk')">Tentang layanan Belajar Yuk!!</x-arrow-link>
            </div>
        </div>
    </section>
</x-layouts.app>
