<x-layouts.app
    title="Portofolio — ASD Production"
    description="Galeri karya ASD Production: desain grafis, pembuatan website, fotografi, dan Belajar Yuk!!, dikelompokkan per layanan.">

    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[28rem] rounded-full bg-brand-red/20 blur-3xl" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-brand-red to-brand-yellow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24">
            <x-breadcrumb :items="[['label' => 'Karya']]" />
            <h1 class="mt-4 text-6xl sm:text-7xl">Portofolio <span class="text-gradient">Karya</span></h1>
            <p class="mt-4 max-w-2xl text-lg text-neutral-300">
                {{ $total }} karya, dikelompokkan per layanan supaya kamu langsung menemukan yang relevan dengan kebutuhanmu.
            </p>
        </div>
    </section>

    @if ($total > 0)
        {{-- Lompat ke kelompok layanan --}}
        {{-- Scroll-spy: tombol kelompok yang sedang terlihat ikut menyala --}}
        <nav aria-label="Lompat ke layanan" class="sticky top-16 z-30 lg:top-0 border-b border-ink-line bg-ink/90 backdrop-blur"
             x-data="{
                active: null,
                spy() {
                    // Aktif = kelompok terakhir yang bagian atasnya sudah melewati bawah bilah ini.
                    const line = $el.getBoundingClientRect().bottom + 24;
                    let current = null;
                    document.querySelectorAll('[data-galeri-grup]').forEach(s => { if (s.getBoundingClientRect().top <= line) current = s.id });
                    this.active = current;
                },
             }"
             @scroll.window.throttle.100ms="spy()"
             x-init="
                spy();
                $watch('active', id => {
                    const a = $el.querySelector(`[href='#${id}']`);
                    const ul = $el.querySelector('ul');
                    if (a) ul.scrollTo({ left: a.parentElement.offsetLeft - (ul.clientWidth - a.offsetWidth) / 2, behavior: 'smooth' });
                });
             ">
            <div class="relative mx-auto max-w-6xl">
                <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-6 bg-gradient-to-r from-ink to-transparent sm:hidden" aria-hidden="true"></div>
                <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-6 bg-gradient-to-l from-ink to-transparent sm:hidden" aria-hidden="true"></div>
                <ul class="flex gap-2 overflow-x-auto px-4 py-3 [scrollbar-width:none] sm:px-6 [&::-webkit-scrollbar]:hidden">
                    @foreach ($groups as $group)
                        @php($id = 'karya-'.$group['slug'])
                        @php($idle = count($group['projects']) > 0 ? 'border-ink-line text-neutral-300 hover:text-white' : 'border-ink-line text-neutral-500')
                        <li class="shrink-0">
                            <a href="#{{ $id }}"
                               :aria-current="active === @js($id) ? 'true' : null"
                               :class="{
                                   'border-transparent bg-gradient-to-r from-brand-red to-brand-yellow text-ink': active === @js($id),
                                   @js($idle): active !== @js($id),
                               }"
                               class="inline-flex h-10 items-center gap-2 rounded-full border px-4 text-sm font-semibold transition hover:border-brand-yellow focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-yellow {{ $idle }}">
                                <x-icon :name="$group['icon']" class="size-4" />
                                {{ $group['name'] }}
                                <span class="rounded-full bg-black/30 px-2 py-0.5 text-xs">{{ count($group['projects']) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>

        {{-- Satu bagian per layanan --}}
        @foreach ($groups as $group)
            <section id="karya-{{ $group['slug'] }}" data-galeri-grup class="scroll-mt-36 border-b border-ink-line {{ $loop->even ? 'bg-ink-soft/40' : '' }}">
                <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div class="flex items-center gap-4">
                            <div class="grid size-12 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-red to-brand-yellow text-ink">
                                <x-icon :name="$group['icon']" />
                            </div>
                            <div>
                                <h2 class="text-4xl leading-none sm:text-5xl">{{ $group['name'] }}</h2>
                                <p class="mt-1 text-sm text-neutral-400">{{ $group['short_description'] }}</p>
                            </div>
                        </div>
                        <a href="{{ $group['url'] }}" class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-brand-yellow hover:gap-2 transition-all">
                            Tentang layanan ini <x-icon name="arrow-right" class="size-4" />
                        </a>
                    </div>

                    @if (count($group['projects']))
                        <div class="mt-8 grid gap-6 sm:grid-cols-2 md:grid-cols-3">
                            {{--
                                Karya pilihan sudah diurutkan paling depan. Karya pilihan pertama ditonjolkan selebar
                                2 kolom hanya bila itu membuat grid 3 kolom terisi penuh (jumlah karya 2, 5, 8, ...).
                            --}}
                            @php($fillsGrid = (count($group['projects']) + 1) % 3 === 0)
                            @foreach ($group['projects'] as $project)
                                @php($wide = $loop->first && $project['is_featured'] && $fillsGrid)
                                <x-project-card :project="$project" :service-name="$group['name']" :wide="$wide"
                                                @class(['md:col-span-2' => $wide]) />
                            @endforeach
                        </div>
                    @else
                        {{-- Ringkas: kelompok kosong tidak perlu menyita satu layar penuh --}}
                        <x-empty-state class="mt-6 !py-8" :icon="$group['icon']" :title="'Karya '.$group['name'].' segera hadir'">
                            Karya untuk layanan ini sedang disiapkan.
                            <x-slot:actions>
                                <a href="{{ $group['url'] }}" class="btn-ghost py-2 text-sm">Tentang {{ $group['name'] }}</a>
                            </x-slot:actions>
                        </x-empty-state>
                    @endif
                </div>
            </section>
        @endforeach
    @else
        <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
            <x-empty-state title="Portofolio sedang disiapkan">
                Karya akan segera tampil di sini. Sementara itu, minta contoh karya lewat WhatsApp.
                <x-slot:actions>
                    <a href="{{ route('home') }}#kontak" class="btn-primary">Hubungi Saya</a>
                </x-slot:actions>
            </x-empty-state>
        </section>
    @endif
</x-layouts.app>
