<x-layouts.app
    title="Layanan | ASD Production"
    description="Empat layanan ASD Production: Belajar Yuk!!, desain grafis, pembuatan website, dan fotografi.">

    <x-page-opener :crumbs="[['label' => 'Layanan']]"
        heading="Layanan yang saling melengkapi untuk satu brand"
        lead="Ambil satu, atau gabungkan: logo, foto produk, dan website yang tampil senada."
        image="images/projects/fotografi-ai/batik-1.jpg" :notice="\App\Support\WorkHighlights::AI_SAMPLE" />

    @forelse ($services as $service)
        @php($image = \App\Support\ServiceImage::page($service['slug']))
        <section id="{{ $service['slug'] }}" @class(['scroll-mt-14 py-[88px] text-asd-ink', $loop->odd ? 'bg-white' : 'bg-asd-mist'])>
            <div class="asd-container grid items-center gap-x-[72px] gap-y-10 lg:grid-cols-2">
                <div @class(['lg:order-2' => $loop->even && $image])>
                    <h2 class="asd-heading-section">{{ $service['name'] }}</h2>
                    <p class="pt-4 pb-6 text-lg leading-[1.6] text-asd-muted">{{ $service['short_description'] }}</p>
                    @if (count($service['highlights']))
                        <h3 class="asd-heading-item pb-2.5 text-[17px]!">Yang bisa Anda pesan</h3>
                        <x-check-list :items="$service['highlights']" class="mb-6" />
                    @endif
                    <div class="flex flex-wrap items-center gap-x-7 gap-y-3">
                        <a href="{{ $service['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary">
                            <x-icon name="whatsapp" class="size-5" /> Tanya harga<span class="sr-only"> {{ $service['name'] }}</span>
                        </a>
                        <x-arrow-link :href="$service['url']">Pelajari<span class="sr-only"> {{ $service['name'] }}</span></x-arrow-link>
                        @if ($service['projects_count'])
                            <x-arrow-link :href="$service['url'].'#karya-layanan'">Lihat {{ $service['projects_count'] }} karya<span class="sr-only"> {{ $service['name'] }}</span></x-arrow-link>
                        @endif
                    </div>
                </div>
                @if ($image)
                    <figure>
                        <x-protected-image class="aspect-[4/3] rounded-[4px] border border-asd-line [&_img]:object-left-top" :src="$image['src']" :alt="$image['alt']" />
                        <figcaption class="pt-2.5 text-[15px] text-asd-muted">{{ $image['notice'] }}</figcaption>
                    </figure>
                @endif
            </div>
        </section>
    @empty
        <section class="asd-section bg-white text-asd-ink">
            <div class="asd-container">
                <h2 class="asd-heading-section">Layanan sedang disiapkan</h2>
                <p class="pt-4 pb-6 text-lg leading-[1.6] text-asd-muted">Sementara itu, ceritakan kebutuhan Anda langsung lewat WhatsApp.</p>
                <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary"><x-icon name="whatsapp" class="size-5" /> Chat WhatsApp</a>
            </div>
        </section>
    @endforelse

    {{-- BELAJAR YUK!! --}}
    <section class="bg-asd-yellow py-[72px] text-asd-ink [&_a]:focus-visible:outline-asd-ink">
        <div class="asd-container flex flex-wrap items-center justify-between gap-x-12 gap-y-6">
            <div class="max-w-[680px]">
                <h2 class="asd-heading-section">Mencari kelas belajar?</h2>
                <p class="pt-3 text-[19px] leading-[1.55]">Kelas agama dan akademik ada di Belajar Yuk!!, online atau guru datang ke rumah.</p>
            </div>
            <a href="{{ route('belajar-yuk') }}" class="btn-dark">Buka Belajar Yuk!!</a>
        </div>
    </section>

    {{-- TANYA JAWAB --}}
    <section id="tanya" class="asd-section scroll-mt-14 bg-white text-asd-ink">
        <div class="asd-container grid items-start gap-x-[72px] gap-y-9 lg:grid-cols-2">
            <h2 class="asd-heading-section">Pertanyaan seputar layanan</h2>
            <x-faq-list :items="$faqs" />
        </div>
    </section>
</x-layouts.app>
