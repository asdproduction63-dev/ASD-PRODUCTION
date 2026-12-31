<x-layouts.app
    :title="$project['title'].' (Karya '.$service['name'].') | ASD Production'"
    :description="$project['summary']">

    @php
        $first = $gallery[0] ?? null;
        $isWebsite = $service['slug'] === 'pembuatan-website';
        $note = $story['gallery_note'] ?? $project['notice'];
        $background = $story['background'] ?? preg_split('/\R+/', trim($project['description'] ?: $project['summary']));
        $frame = 'aspect-[4/3] bg-[#e4e5e9]! [&_img]:object-contain!';
    @endphp

    {{-- PEMBUKA --}}
    <section class="bg-asd-ink text-white">
        <div class="asd-container pt-8 pb-[88px]">
            <x-breadcrumb class="text-[15px]" :items="[
                ['label' => 'Karya', 'href' => route('portfolio.index')],
                ['label' => $service['name'], 'href' => route('portfolio.index').'#karya-'.$service['slug']],
                ['label' => $project['title']],
            ]" />
            <div class="grid items-center gap-x-16 gap-y-12 pt-10 lg:grid-cols-2">
                <div class="flex flex-col items-start gap-[22px]">
                    <a href="{{ $service['url'] }}" class="inline-flex min-h-11 items-center text-lg font-semibold text-asd-yellow underline-offset-4 hover:underline">{{ $service['name'] }}</a>
                    <h1 class="asd-heading-page text-[clamp(38px,4.4vw,62px)]!">{{ $project['title'] }}</h1>
                    <p class="text-xl leading-[1.55] text-asd-on-dark-strong">{{ $story['lead'] ?? $project['summary'] }}</p>
                    <dl class="flex w-full flex-wrap gap-x-7 gap-y-[18px] border-t border-[#4a4c55] pt-5">
                        @foreach ($facts as $label => $value)
                            <div class="min-w-[150px] flex-1">
                                <dt class="text-[15px] text-asd-on-dark">{{ $label }}</dt>
                                <dd class="pt-1 text-[17px] leading-[1.4] font-semibold">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <div class="flex flex-wrap gap-3">
                        @if ($project['live_url'])
                            <a href="{{ $project['live_url'] }}" target="_blank" rel="noopener" class="btn-primary">
                                Buka situsnya <x-icon name="arrow-right" class="size-[18px]" stroke-width="2" /><span class="sr-only">(tab baru)</span>
                            </a>
                        @endif
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="{{ $project['live_url'] ? 'btn-ghost' : 'btn-primary' }}">
                            <x-icon name="whatsapp" class="size-5" /> Saya mau seperti ini
                        </a>
                    </div>
                </div>
                @if ($first)
                    <x-protected-image class="aspect-[4/3] rounded-[6px] [&_img]:object-left-top" data-no-reveal eager
                        :src="$first['src']" :alt="$first['alt']" :width="1200" :height="900" />
                @endif
            </div>
        </div>
    </section>

    {{-- LATAR BELAKANG + LINGKUP --}}
    <section id="ringkasan" class="asd-section scroll-mt-16 bg-white text-asd-ink">
        <div @class(['asd-container grid items-start gap-x-[72px] gap-y-12', 'lg:grid-cols-2' => $story])>
            <div class="max-w-[740px]">
                <h2 class="asd-heading-section">{{ $story ? 'Latar belakang' : 'Tentang karya' }}</h2>
                @foreach ($background as $paragraph)
                    <p class="pt-[18px] text-[19px] leading-[1.65] text-asd-muted">{{ $paragraph }}</p>
                @endforeach
            </div>
            @if ($story)
                <div>
                    <h2 class="asd-heading-section mb-5">Lingkup pekerjaan</h2>
                    <ul>
                        @foreach ($story['scope'] as $item)
                            <li class="border-t border-asd-line-strong py-[15px] text-lg font-medium">{{ $item }}</li>
                        @endforeach
                    </ul>
                    @if ($project['live_url'])
                        <p class="border-t border-asd-line-strong pt-2 text-[17px] text-asd-muted">Alamat:
                            <a href="{{ $project['live_url'] }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center font-semibold text-asd-red-dark underline underline-offset-4 [overflow-wrap:anywhere] hover:text-asd-red-deep">{{ preg_replace('#^https?://|/$#', '', $project['live_url']) }}</a>
                        </p>
                    @endif
                </div>
            @endif
        </div>
    </section>

    {{-- KEUNGGULAN --}}
    @if ($story)
        <section id="fitur" class="asd-section scroll-mt-16 bg-asd-ink text-white">
            <div class="asd-container">
                <h2 class="asd-heading-section mb-11">{{ $story['features_title'] }}</h2>
                <div class="grid grid-cols-[repeat(auto-fit,minmax(min(240px,100%),1fr))] gap-x-7 gap-y-9">
                    @foreach ($story['features'] as [$title, $text])
                        <div class="border-t-[3px] border-asd-red pt-5">
                            <h3 class="asd-heading-item">{{ $title }}</h3>
                            <p class="pt-2 text-[17px] leading-[1.6] text-asd-on-dark">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ISI APLIKASI: rincian modul dari deskripsi karya --}}
    @if ($story && count($modules))
        <section id="isi" class="asd-section scroll-mt-16 bg-white text-asd-ink">
            <div class="asd-container">
                <h2 class="asd-heading-section mb-10">Isi aplikasinya</h2>
                @foreach ($modules as [$name, $text])
                    <div class="grid gap-x-[72px] gap-y-1.5 border-t border-asd-line-strong py-5 lg:grid-cols-[1fr_3fr]">
                        <h3 class="asd-heading-item">{{ $name }}</h3>
                        <p class="text-[17px] leading-[1.6] text-asd-muted">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- GALERI --}}
    @if (count($gallery))
        <section id="galeri" class="asd-section scroll-mt-16 bg-asd-mist text-asd-ink" data-no-reveal>
            @if ($isWebsite)
                {{-- Digulir: judul dan daftar tampilan diam di kiri. Induknya tidak boleh overflow-hidden (sticky berhenti). --}}
                <div class="asd-container flex flex-col gap-x-14 gap-y-9 lg:flex-row lg:items-start">
                    <div class="lg:sticky lg:top-24 lg:w-[270px] lg:shrink-0">
                        <h2 class="asd-heading-section">Tampilan website</h2>
                        @if ($note)
                            <p class="pt-3 text-base leading-[1.55] text-asd-muted">{{ $note }}</p>
                        @endif
                        <ul class="mt-6 max-lg:hidden">
                            @foreach ($gallery as $image)
                                <li class="border-t border-asd-line-strong py-[13px] text-[17px] leading-[1.45]">{{ Str::before($image['caption'], ':') }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="flex min-w-0 grow flex-col gap-16">
                        @foreach ($gallery as $image)
                            <figure>
                                <x-protected-image class="{{ $frame }} rounded-[6px] ring-1 ring-[#d5d6db]" :src="$image['src']" :alt="$image['alt']" :width="1200" :height="900" />
                                <figcaption class="pt-3.5 text-lg leading-[1.5]">{{ $image['caption'] }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="asd-container" x-data="{ shown: 0 }" role="region" aria-label="Galeri {{ $project['title'] }}">
                    <div class="mb-9 flex flex-wrap items-end justify-between gap-x-10 gap-y-2.5">
                        <h2 class="asd-heading-section">Galeri</h2>
                        @if ($note)
                            <p class="text-base text-asd-muted">{{ $note }}</p>
                        @endif
                    </div>
                    <div class="flex flex-col gap-6 lg:flex-row">
                        <div class="min-w-0 grow">
                            @foreach ($gallery as $image)
                                <figure x-show="shown === {{ $loop->index }}" @if (! $loop->first) x-cloak @endif>
                                    <x-protected-image class="{{ $frame }} rounded-[4px]" :src="$image['src']" :alt="$image['alt']" :width="1200" :height="900" />
                                    <figcaption class="pt-3.5 text-lg leading-[1.5]">{{ $image['caption'] }}</figcaption>
                                </figure>
                            @endforeach
                        </div>
                        @if (count($gallery) > 1)
                            <div class="grid shrink-0 grid-cols-3 content-start gap-3 lg:w-[270px] lg:grid-cols-2">
                                @foreach ($gallery as $image)
                                    <button type="button" @click="shown = {{ $loop->index }}" aria-label="Tampilkan: {{ $image['caption'] }}"
                                            :aria-pressed="shown === {{ $loop->index }}"
                                            :class="shown === {{ $loop->index }} ? 'border-asd-red' : 'border-transparent hover:border-asd-line-strong'"
                                            class="overflow-hidden rounded-[6px] border-[3px]">
                                        <x-protected-image class="aspect-[4/3] [&_img]:object-left-top" :src="$image['src']" alt="" />
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endif
            <p class="asd-container pt-10 text-[15px] text-asd-muted">Gambar ditampilkan dalam versi beresolusi rendah dan berwatermark. Hak cipta © ASD Production.</p>
        </section>
    @endif

    {{-- KARYA LAIN + SEBELUMNYA/BERIKUTNYA (dalam layanan yang sama) --}}
    <section id="terkait" class="asd-section scroll-mt-16 bg-white text-asd-ink">
        <div class="asd-container">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-x-10 gap-y-3">
                <h2 class="asd-heading-section">Karya lain di {{ $service['name'] }}</h2>
                <x-arrow-link :href="route('portfolio.index')">Semua karya</x-arrow-link>
            </div>
            @if (count($related))
                <div class="grid grid-cols-[repeat(auto-fill,minmax(min(480px,100%),1fr))] gap-x-7 gap-y-12">
                    @foreach ($related as $item)
                        <x-work-card :work="$item" show-service />
                    @endforeach
                </div>
            @else
                <p class="text-lg text-asd-muted">Belum ada karya lain di {{ $service['name'] }}.</p>
            @endif

            @if ($siblingCount > 1)
                <nav aria-label="Navigasi karya {{ $service['name'] }}" class="mt-16 grid gap-x-7 gap-y-2 border-t border-asd-line-strong pt-5 sm:grid-cols-[1fr_auto_1fr]">
                    <div>
                        @if ($previous)
                            <a href="{{ $previous['url'] }}" rel="prev" class="block py-1.5 hover:text-asd-red-dark">
                                <span class="block text-base text-asd-muted">Sebelumnya</span>
                                <span class="block text-lg font-semibold">{{ $previous['title'] }}</span>
                            </a>
                        @endif
                    </div>
                    <a href="{{ route('portfolio.index') }}#karya-{{ $service['slug'] }}" class="inline-flex min-h-11 items-center text-base font-semibold text-asd-red-dark underline-offset-4 hover:underline max-sm:order-last">Karya {{ $service['name'] }}: {{ $position }} / {{ $siblingCount }}</a>
                    <div class="sm:text-right">
                        @if ($next)
                            <a href="{{ $next['url'] }}" rel="next" class="block py-1.5 hover:text-asd-red-dark">
                                <span class="block text-base text-asd-muted">Berikutnya</span>
                                <span class="block text-lg font-semibold">{{ $next['title'] }}</span>
                            </a>
                        @endif
                    </div>
                </nav>
            @endif
        </div>
    </section>
</x-layouts.app>
