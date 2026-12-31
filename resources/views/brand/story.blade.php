<x-layouts.app
    title="Cerita Brand | ASD Production"
    description="ASD Production dibangun oleh dua sahabat: siapa kami, nilai kerja, makna logo, dan cara bekerja dengan Anda.">

    {{-- PEMBUKA --}}
    <section class="relative overflow-hidden bg-asd-ink text-white">
        <img src="{{ asset('images/projects/fotografi-ai/wisuda-1.jpg') }}" alt="" width="1200" height="900" decoding="async" class="absolute inset-0 size-full object-cover">
        <div class="absolute inset-0 bg-[linear-gradient(90deg,#121316_30%,rgb(18_19_22/0.55)_100%)] max-md:bg-asd-ink/80" aria-hidden="true"></div>
        <div class="asd-container relative flex flex-col gap-6 pt-8 pb-[88px]">
            <x-breadcrumb class="text-[15px]" :items="[['label' => 'Tentang']]" />
            <h1 class="asd-heading-page max-w-[13em] pt-8">Dibangun oleh dua sahabat, dikerjakan dengan sepenuh hati</h1>
            <p class="max-w-[34em] text-xl leading-[1.6] text-asd-on-dark-strong">ASD Production menggabungkan desain, website, fotografi, dan kelas belajar dalam satu brand.</p>
        </div>
        <p class="asd-container absolute inset-x-0 bottom-5 text-sm text-asd-on-dark-strong md:text-right">{{ \App\Support\WorkHighlights::AI_SAMPLE }}</p>
    </section>

    {{-- SIAPA KAMI (teks dari pemilik brand) --}}
    <section id="sosok" class="asd-section scroll-mt-16 bg-white text-asd-ink">
        <div class="asd-container grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] items-center gap-x-[72px] gap-y-9">
            <div>
                <h2 class="asd-heading-section">Siapa kami</h2>
                <p class="pt-5 text-[19px] leading-[1.65] text-asd-muted">{{ $story['friendship']['text'] }}</p>
                @foreach ($story['owner_bio'] as $paragraph)
                    <p class="pt-4 text-[19px] leading-[1.65] text-asd-muted">{{ $paragraph }}</p>
                @endforeach
                <p class="pt-6 text-lg leading-[1.6]"><strong class="font-bold">{{ $story['owner_name'] }}</strong><br>{{ $story['owner_role'] }}</p>
            </div>
            {{-- Foto Alif bila sudah ada (public/images/brand/alif.webp|jpg); sementara logo ASD --}}
            @if ($ownerPhoto)
                <img src="{{ $ownerPhoto }}" alt="Foto {{ $story['owner_name'] }}" width="800" height="600" loading="lazy" decoding="async" class="aspect-[4/3] w-full rounded-[4px] object-cover">
            @else
                <div class="grid place-items-center rounded-[4px] bg-asd-ink p-12">
                    <div class="w-[72%] max-w-80"><x-logo fluid /></div>
                </div>
            @endif
        </div>
    </section>

    {{-- TIGA NILAI --}}
    <section id="nilai" class="asd-section scroll-mt-16 bg-asd-mist text-asd-ink">
        <div class="asd-container grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] items-start gap-x-[72px] gap-y-9">
            <h2 class="asd-heading-section">Tiga kata yang menuntun cara kerja</h2>
            <div>
                @foreach ([
                    ['Berani', 'Merah pada logo menggambarkan keberanian, semangat, dan kekuatan.'],
                    ['Kreatif', 'Kuning ke oranye pada huruf S melambangkan kreativitas, optimisme, dan inovasi.'],
                    ['Tuntas', 'Setiap pekerjaan dikerjakan dengan tegas dan sepenuh hati, sampai selesai.'],
                ] as [$value, $text])
                    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(180px,100%),1fr))] gap-x-7 gap-y-1.5 border-t border-asd-line-strong py-5">
                        <h3 class="asd-heading-item">{{ $value }}</h3>
                        <p class="text-[17px] leading-[1.6] text-asd-muted">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- MAKNA LOGO --}}
    <section id="logo" class="asd-section scroll-mt-16 bg-white text-asd-ink">
        <div class="asd-container">
            <h2 class="asd-heading-section mb-10">Makna di balik logo</h2>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(min(260px,100%),1fr))] gap-8">
                @foreach ([
                    ['A, S, D', 'Inisial Alif Septiandy David, disusun menjadi satu bentuk yang utuh.', 'border-asd-red'],
                    ['Lingkaran', 'Kesatuan dan kesinambungan, dengan visi jangka panjang yang selalu berkembang.', 'border-asd-yellow'],
                    ['Huruf yang simetris', 'Bentuk kokoh dan simetris menunjukkan stabilitas dan keandalan.', 'border-asd-ink'],
                ] as [$title, $text, $border])
                    <div class="border-t-[3px] pt-5 {{ $border }}">
                        <h3 class="asd-heading-item">{{ $title }}</h3>
                        <p class="pt-2 text-[17px] leading-[1.6] text-asd-muted">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CARA KERJA --}}
    <section id="cara" class="asd-section scroll-mt-16 bg-asd-mist text-asd-ink">
        <div class="asd-container">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-x-10 gap-y-3">
                <h2 class="asd-heading-section">Cara bekerja dengan Anda</h2>
                <x-arrow-link :href="route('contact').'#kontak'">Mulai percakapan</x-arrow-link>
            </div>
            <x-work-steps />
        </div>
    </section>

    {{-- KARYA --}}
    @if (count($works))
        <section id="karya" class="asd-section scroll-mt-16 bg-white text-asd-ink">
            <div class="asd-container">
                <div class="mb-10 flex flex-wrap items-end justify-between gap-x-10 gap-y-3">
                    <h2 class="asd-heading-section">Karya yang sudah dibuat</h2>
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
</x-layouts.app>
