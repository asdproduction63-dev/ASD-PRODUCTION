<x-layouts.app
    :title="$project['title'].' (Karya '.$service['name'].') | ASD Production'"
    :description="$project['summary']">

    {{-- JUDUL & INFO --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[28rem] rounded-full bg-brand-red/20 blur-3xl" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-brand-red to-brand-yellow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-6xl px-4 py-12 sm:px-6 md:py-16">
            <x-breadcrumb :items="[
                ['label' => 'Karya', 'href' => route('portfolio.index')],
                ['label' => $service['name'], 'href' => route('portfolio.index').'#karya-'.$service['slug']],
                ['label' => $project['title']],
            ]" />

            <a href="{{ $service['url'] }}" class="mt-6 inline-flex items-center gap-2 rounded-full border border-brand-yellow/40 px-3 py-1 text-xs font-semibold tracking-widest text-brand-yellow uppercase hover:bg-brand-yellow/10">
                <x-icon :name="$service['icon']" class="size-4" /> {{ $service['name'] }}
            </a>
            <h1 class="mt-4 max-w-4xl text-5xl leading-none sm:text-7xl">{{ $project['title'] }}</h1>

            <dl class="mt-6 flex flex-wrap gap-x-10 gap-y-3 text-sm">
                @if ($project['client_name'])
                    <div><dt class="text-neutral-400">Klien</dt><dd class="font-semibold text-white">{{ $project['client_name'] }}</dd></div>
                @endif
                @if ($project['year'])
                    <div><dt class="text-neutral-400">Tahun</dt><dd class="font-semibold text-white">{{ $project['year'] }}</dd></div>
                @endif
                <div><dt class="text-neutral-400">Layanan</dt><dd class="font-semibold text-white">{{ $service['name'] }}</dd></div>
            </dl>

            @if ($project['live_url'])
                <a href="{{ $project['live_url'] }}" target="_blank" rel="noopener" class="btn-primary mt-8 inline-flex">
                    Kunjungi situs <x-icon name="arrow-right" class="size-5" />
                </a>
            @endif
        </div>
    </section>

    {{-- GALERI + DESKRIPSI --}}
    <section class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-[1.6fr_1fr] lg:gap-14">
        {{-- Galeri: carousel geser di HP/tablet, tumpuk vertikal di desktop --}}
        <div class="min-w-0" x-data="{ current: 1, total: {{ count($gallery) }} }">
            <div class="-mx-4 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 [scrollbar-width:none] sm:-mx-6 sm:px-6 lg:mx-0 lg:block lg:space-y-6 lg:overflow-visible lg:px-0 [&::-webkit-scrollbar]:hidden"
                 aria-label="Galeri {{ $project['title'] }}" role="region" tabindex="0"
                 @scroll.debounce.50ms="current = Math.round($el.scrollLeft / $el.firstElementChild.offsetWidth) + 1">
                @foreach ($gallery as $image)
                    <x-protected-image class="aspect-[4/3] w-[88%] shrink-0 snap-center rounded-2xl border border-ink-line sm:w-[80%] lg:w-full"
                        :src="$image['src']" :alt="$image['alt']" :hue="$image['hue']"
                        :width="1200" :height="900" :eager="$loop->first" />
                @endforeach
            </div>
            @if (count($gallery) > 1)
                <p class="mt-3 text-center text-sm font-semibold text-neutral-300 lg:hidden" aria-live="polite">
                    <span x-text="current">1</span> / {{ count($gallery) }} <span class="font-normal text-neutral-400">(geser untuk melihat)</span>
                </p>
            @endif
            <p class="mt-4 text-xs text-neutral-400">Gambar ditampilkan dalam versi beresolusi rendah dan berwatermark. Hak cipta © ASD Production.</p>
        </div>

        <aside class="space-y-6 lg:sticky lg:top-24 lg:h-fit">
            <div>
                <h2 class="text-3xl">Tentang Karya</h2>
                <div class="mt-3 space-y-4 text-neutral-300">
                    @foreach (preg_split('/\R{2,}/', trim($project['description'] ?: $project['summary'])) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            {{-- CTA --}}
            <div class="rounded-2xl bg-gradient-to-br from-brand-red to-brand-yellow p-px">
                <div class="rounded-[calc(1rem-1px)] bg-ink p-6">
                    <h2 class="text-3xl">Mau yang <span class="text-gradient">serupa?</span></h2>
                    <p class="mt-2 text-sm text-neutral-300">Ceritakan kebutuhanmu lewat WhatsApp.</p>
                    <div class="mt-5 flex flex-col gap-3">
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary">
                            <x-icon name="whatsapp" class="size-5" /> Chat WhatsApp
                        </a>
                        <a href="{{ $emailUrl }}" class="btn-ghost">
                            <x-icon name="mail" class="size-5" /> Kirim email
                        </a>
                    </div>
                </div>
            </div>

            <a href="{{ $service['url'] }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-yellow transition-all hover:gap-2">
                Lihat layanan {{ $service['name'] }} <x-icon name="arrow-right" class="size-4" />
            </a>
        </aside>
    </section>

    {{-- NAVIGASI SEBELUMNYA / BERIKUTNYA (dalam layanan yang sama) --}}
    @if ($siblingCount > 1)
        <nav aria-label="Navigasi karya {{ $service['name'] }}" class="border-t border-ink-line">
            <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
                <div class="flex items-center justify-between gap-4 text-sm">
                    <a href="{{ route('portfolio.index') }}#karya-{{ $service['slug'] }}" class="font-semibold text-neutral-300 hover:text-brand-yellow">
                        ← Semua karya {{ $service['name'] }}
                    </a>
                    <span class="text-neutral-400">{{ $position }} / {{ $siblingCount }}</span>
                </div>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @if ($previous)
                        <a href="{{ $previous['url'] }}" rel="prev" class="group flex items-center gap-4 rounded-2xl border border-ink-line bg-ink-soft p-5 transition hover:border-brand-yellow/60">
                            <x-icon name="arrow-right" class="size-6 shrink-0 rotate-180 text-brand-yellow transition group-hover:-translate-x-1" />
                            <span>
                                <span class="block text-xs font-semibold tracking-widest text-neutral-400 uppercase">Sebelumnya</span>
                                <span class="mt-0.5 block font-semibold text-white">{{ $previous['title'] }}</span>
                            </span>
                        </a>
                    @else
                        <span class="hidden sm:block" aria-hidden="true"></span>
                    @endif
                    @if ($next)
                        <a href="{{ $next['url'] }}" rel="next" class="group flex items-center justify-end gap-4 rounded-2xl border border-ink-line bg-ink-soft p-5 text-right transition hover:border-brand-yellow/60">
                            <span>
                                <span class="block text-xs font-semibold tracking-widest text-neutral-400 uppercase">Berikutnya</span>
                                <span class="mt-0.5 block font-semibold text-white">{{ $next['title'] }}</span>
                            </span>
                            <x-icon name="arrow-right" class="size-6 shrink-0 text-brand-yellow transition group-hover:translate-x-1" />
                        </a>
                    @endif
                </div>
            </div>
        </nav>
    @endif

    {{-- KARYA LAIN --}}
    <section class="border-t border-ink-line">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <h2 class="text-4xl sm:text-5xl">Karya <span class="text-gradient">{{ $service['name'] }}</span> Lainnya</h2>
                <a href="{{ route('portfolio.index') }}" class="text-sm font-semibold text-brand-yellow hover:underline">Semua karya →</a>
            </div>
            @if (count($related))
                <div class="mt-8 grid gap-6 sm:grid-cols-2 md:grid-cols-3">
                    @foreach ($related as $item)
                        <x-project-card :project="$item" :service-name="$service['name']" />
                    @endforeach
                </div>
            @else
                <x-empty-state class="mt-8" :icon="$service['icon']" title="Belum ada karya lain">
                    Ini satu-satunya karya {{ $service['name'] }} saat ini. Lihat layanan lain di portofolio.
                </x-empty-state>
            @endif
        </div>
    </section>
</x-layouts.app>
