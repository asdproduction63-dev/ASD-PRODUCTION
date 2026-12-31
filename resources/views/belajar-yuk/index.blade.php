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
                src="images/projects/belajaryuk-akademik/beranda.jpg" alt="Beranda BelajarYuk!! Akademik dengan daftar kelas dan harganya" />
        </x-slot:media>
    </x-page-opener>

    {{-- DUA JALUR --}}
    <section id="jalur" class="scroll-mt-16 bg-white py-[72px] text-asd-ink">
        <div class="asd-container grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] gap-6">
            @foreach ([
                ['Kelas online', 'Belajar berkelompok dengan jadwal tetap. Pilih kelas, lalu daftar.', $akademikUrl, 'Lihat '.$courseCount.' kelas'],
                ['Guru ke rumah', 'Kelas private. Mata pelajaran dan jadwal menyesuaikan kebutuhan siswa.', $ngajiUrl, 'Ajukan kelas private'],
            ] as [$title, $text, $url, $action])
                <article class="rounded-[4px] border border-asd-line p-[clamp(22px,3vw,32px)]">
                    <h2 class="asd-heading-card text-[30px]!">{{ $title }}</h2>
                    <p class="pt-2.5 pb-3.5 text-lg leading-[1.6] text-asd-muted">{{ $text }}</p>
                    <x-arrow-link :href="$url" target="_blank" rel="noopener">{{ $action }}</x-arrow-link>
                </article>
            @endforeach
        </div>
    </section>

    {{-- DAFTAR KELAS --}}
    <section id="kelas" class="scroll-mt-16 bg-asd-mist py-[88px] text-asd-ink">
        <div class="asd-container flex flex-col gap-14">
            <h2 class="asd-heading-section">Pilih kelas</h2>
            @foreach ($categories as $category)
                <div class="flex flex-wrap gap-x-14 gap-y-4">
                    <h3 class="asd-heading-card flex-[1_1_220px] text-[26px]!">{{ $category['label'] }}</h3>
                    <div class="min-w-0 flex-[3_1_600px] border-t-2 border-asd-ink">
                        @foreach ($category['courses'] as $course)
                            <x-course-row :course="$course" heading="h4">
                                <x-arrow-link :href="$category['url']" target="_blank" rel="noopener">Daftar <span class="sr-only">kelas {{ $course['title'] }}</span></x-arrow-link>
                            </x-course-row>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ALUR --}}
    <section id="mulai" class="asd-section scroll-mt-16 bg-white text-asd-ink">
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
    <section id="alat" class="asd-section scroll-mt-16 bg-asd-mist text-asd-ink">
        <div class="asd-container grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] items-center gap-x-[72px] gap-y-9">
            <x-protected-image class="aspect-[16/10] rounded-[4px] border border-asd-line [&_img]:object-left-top"
                src="images/projects/buku-ngaji/rekap-pertemuan.jpg" alt="Rekap pertemuan Buku Ngaji Digital" />
            <div>
                <h2 class="asd-heading-section">Perkembangan mengaji tercatat</h2>
                <p class="py-4 text-lg leading-[1.6] text-asd-muted">Guru mencatat bacaan, hafalan, dan tajwid di Buku Ngaji Digital. Rekapnya tersusun sendiri setiap pekan dan bulan.</p>
                @if ($bukuNgajiUrl)
                    <x-arrow-link :href="$bukuNgajiUrl">Tentang Buku Ngaji Digital</x-arrow-link>
                @endif
            </div>
        </div>
    </section>

    {{-- TANYA JAWAB --}}
    <section id="tanya" class="asd-section scroll-mt-16 bg-white text-asd-ink">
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
