<x-layouts.app
    title="Produk: Aplikasi Siap Pakai | ASD Production"
    description="Aplikasi siap pakai dari ASD Production: Buku Ngaji Digital, TPQ Monitor, BelajarYuk!! Akademik, dan Toko Online. Minta demo lewat WhatsApp.">

    <x-page-opener :crumbs="[['label' => 'Produk']]"
        heading="Aplikasi siap pakai untuk lembaga dan usaha Anda"
        lead="Dikembangkan dari kebutuhan nyata guru, pengurus, dan pemilik usaha. Pilih yang sesuai, lalu minta demo." />

    <section class="bg-white pt-12 pb-16 text-asd-ink">
        <div class="asd-container">
            @foreach ($products as $product)
                <article id="{{ $product['slug'] }}" @class(['grid scroll-mt-14 items-center gap-x-[72px] gap-y-9 border-b border-asd-line py-14 last:border-0', $loop->even ? 'lg:grid-cols-[7fr_5fr]' : 'lg:grid-cols-[5fr_7fr]'])>
                    <div @class(['flex flex-col items-start gap-3.5', 'lg:order-2' => $loop->even])>
                        <p class="text-[17px] font-semibold text-asd-red-dark">{{ $product['audience'] }}</p>
                        <h2 class="asd-heading-section">{{ $product['name'] }}</h2>
                        <p class="text-lg leading-[1.6] text-asd-muted">{{ $product['text'] }}</p>
                        <x-check-list class="pb-2.5" :items="$product['points']" :ruled="false" />
                        <a href="{{ $product['demo_url'] }}" target="_blank" rel="noopener" class="btn-outline">Minta demo<span class="sr-only"> {{ $product['name'] }}</span></a>
                    </div>
                    <x-protected-image class="aspect-[16/10] rounded-[4px] border border-asd-line [&_img]:object-left-top"
                        :src="$product['image']" :alt="$product['alt']" :width="1200" :height="900" />
                </article>
            @endforeach
        </div>
    </section>

    <section id="khusus" class="asd-section scroll-mt-14 bg-asd-mist text-asd-ink">
        <div class="asd-container grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] items-start gap-x-[72px] gap-y-9">
            <div>
                <h2 class="asd-heading-section">Belum ada yang cocok?</h2>
                <p class="pt-4 pb-6 text-lg leading-[1.6] text-asd-muted">Ceritakan alur kerja Anda. Aplikasinya bisa dibuat khusus.</p>
                <a href="{{ route('contact', ['layanan' => 'pembuatan-website']) }}#kontak" class="btn-primary">Bahas aplikasi khusus</a>
            </div>
            <div>
                @foreach ([
                    ['Alur kerja', 'Apa yang dicatat setiap hari, dan siapa yang mencatat.'],
                    ['Pengguna', 'Berapa orang yang memakai, dan siapa boleh melihat apa.'],
                    ['Laporan', 'Rekap apa yang Anda butuhkan di akhir pekan atau bulan.'],
                ] as [$title, $text])
                    <div class="grid gap-x-7 gap-y-1.5 border-t border-asd-line-strong py-5 sm:grid-cols-[1fr_2fr]">
                        <h3 class="asd-heading-item">{{ $title }}</h3>
                        <p class="text-[17px] leading-[1.6] text-asd-muted">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
