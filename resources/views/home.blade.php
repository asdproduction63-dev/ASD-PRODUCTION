<x-layouts.app>
    {{-- PEMBUKA --}}
    <section class="bg-asd-ink text-white">
        <div class="asd-container grid grid-cols-[repeat(auto-fit,minmax(min(440px,100%),1fr))] items-center gap-x-16 gap-y-14 pt-12 pb-[88px] min-[1001px]:pt-20">
            <div class="flex flex-col gap-7">
                <h1 class="asd-heading-home">Website, desain, dan foto yang membuat usaha Anda dipercaya</h1>
                <p class="text-xl leading-[1.6] text-asd-on-dark-strong">ASD Production membantu bisnis, komunitas, dan keluarga tampil lebih kuat. Berani, kreatif, dan dikerjakan sampai tuntas.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}#kontak" class="btn-primary">Minta penawaran</a>
                    <a href="{{ route('portfolio.index') }}" class="btn-ghost">Lihat karya</a>
                </div>
            </div>
            <div class="relative pb-[72px] pl-10" data-no-reveal>
                <x-protected-image class="aspect-[4/3] rounded-[6px] [&_img]:object-top" eager
                    src="images/projects/yarka/katalog.jpg" alt="Katalog toko online Yarka" />
                <div class="absolute bottom-0 left-0 w-[62%]">
                    <x-protected-image class="aspect-video rounded-[6px] ring-[6px] ring-asd-ink" eager
                        src="images/projects/system-erp/decision-center.jpg" alt="Decision Center pada System ERP" />
                </div>
            </div>
        </div>
    </section>

    {{-- Layanan dan karya hanya tampil bila sudah ada data (php artisan db:seed) --}}
    @if (count($services))
        <section id="layanan" class="asd-section scroll-mt-16 bg-white text-asd-ink">
            <div class="asd-container">
                <div class="mb-10 flex flex-wrap items-end justify-between gap-x-10 gap-y-3">
                    <h2 class="asd-heading-section">{{ count($services) === 4 ? 'Empat bidang layanan' : 'Bidang layanan' }}</h2>
                    <x-arrow-link :href="route('services.index')">Semua layanan</x-arrow-link>
                </div>
                <div class="grid grid-cols-[repeat(auto-fit,minmax(min(260px,100%),1fr))] gap-6">
                    @foreach ($services as $service)
                        <article class="flex flex-col overflow-hidden rounded-[4px] border border-asd-line">
                            @if ($service['image'])
                                <x-protected-image class="aspect-[4/3]" :src="$service['image']['src']" :alt="$service['image']['alt']" />
                            @endif
                            <div class="flex grow flex-col gap-2.5 px-[22px] pt-[22px] pb-3.5">
                                <h3 class="asd-heading-item">{{ $service['name'] }}</h3>
                                <p class="grow text-base leading-[1.55] text-asd-muted">{{ $service['short_description'] }}</p>
                                @if ($service['image']['notice'] ?? null)
                                    <p class="text-sm text-asd-muted">{{ $service['image']['notice'] }}</p>
                                @endif
                                <x-arrow-link :href="route('services.show', $service['slug'])">Pelajari<span class="sr-only"> {{ $service['name'] }}</span></x-arrow-link>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (count($works))
        <section id="karya" class="asd-section scroll-mt-16 bg-asd-mist text-asd-ink">
            <div class="asd-container">
                <div class="mb-10 flex flex-wrap items-end justify-between gap-x-10 gap-y-3">
                    <h2 class="asd-heading-section">Karya terpilih</h2>
                    <x-arrow-link :href="route('portfolio.index')">Semua karya</x-arrow-link>
                </div>
                <div class="grid grid-cols-[repeat(auto-fit,minmax(min(480px,100%),1fr))] gap-x-7 gap-y-12">
                    @foreach ($works as $work)
                        <x-work-card :work="$work" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- PRODUK --}}
    <section id="produk" class="asd-section scroll-mt-16 bg-white text-asd-ink">
        <div class="asd-container grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] items-center gap-x-[72px] gap-y-9">
            <div>
                <h2 class="asd-heading-section">Aplikasi yang siap dipakai lembaga Anda</h2>
                <p class="py-[18px] text-lg leading-[1.6] text-asd-muted">Dibuat dari kebutuhan nyata guru ngaji dan pengurus TPQ, dan bisa disesuaikan untuk tempat Anda.</p>
                {{-- Halaman Produk menyusul; sampai rutenya ada, tautan menuju Karya --}}
                @if (Route::has('products.index'))
                    <x-arrow-link :href="route('products.index')">Lihat produk</x-arrow-link>
                @else
                    <x-arrow-link :href="route('portfolio.index')">Lihat contohnya di Karya</x-arrow-link>
                @endif
            </div>
            <x-protected-image class="aspect-[16/10] rounded-[4px] border border-asd-line [&_img]:object-left-top"
                src="images/projects/buku-ngaji/catat-setoran.jpg" alt="Halaman Catat Setoran Buku Ngaji Digital" />
        </div>
    </section>

    {{-- BELAJAR YUK!! --}}
    <section class="bg-asd-yellow py-20 text-asd-ink [&_a]:focus-visible:outline-asd-ink">
        <div class="asd-container grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] items-center gap-x-[72px] gap-y-8">
            <div class="flex flex-col items-start gap-5">
                <h2 class="asd-heading-section">Belajar Yuk!!</h2>
                <p class="text-xl leading-[1.55]">Kelas agama &amp; Al-Qur'an dan akademik. Belajar online, atau guru datang langsung ke rumah.</p>
                <a href="{{ route('belajar-yuk') }}" class="btn-dark">Lihat kelas</a>
            </div>
            <ul>
                @foreach ($courses as $course)
                    <li class="flex flex-wrap justify-between gap-x-5 gap-y-1 border-t border-asd-ink py-4 text-lg">
                        <strong class="font-semibold">{{ $course['title'] }}</strong>
                        <span>{{ $course['price_label'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- CARA MULAI --}}
    <section id="cara" class="asd-section scroll-mt-16 bg-white text-asd-ink">
        <div class="asd-container">
            <h2 class="asd-heading-section mb-10">Mulai dengan tiga langkah</h2>
            <x-work-steps />
        </div>
    </section>
</x-layouts.app>
