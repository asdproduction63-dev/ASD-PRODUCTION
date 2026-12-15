<x-layouts.app>
    {{-- HERO: siapa Alif & ASD Production, terlihat di layar pertama --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[32rem] rounded-full bg-brand-red/25 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-48 -left-32 size-[28rem] rounded-full bg-brand-yellow/15 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto grid max-w-6xl items-center gap-10 px-4 pt-12 pb-20 sm:px-6 md:grid-cols-[1.4fr_1fr] md:gap-12 md:py-28">
            {{-- Logo: tampil di semua layar; di HP muncul di atas sapaan, di desktop di samping --}}
            <div class="order-first md:order-last">
                <div class="float-soft mx-auto w-40 sm:w-56 md:w-full md:max-w-[22rem] lg:max-w-[24rem]">
                    <div class="glow-pulse aspect-square rounded-full">
                        <div class="grid size-full place-items-center rounded-full bg-ink p-[4%]">
                            <x-logo fluid eager fetchpriority="high" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center md:text-left">
                <p class="text-base text-neutral-300 sm:text-lg">
                    <span aria-hidden="true">👋</span> Halo, saya
                    <strong class="font-semibold text-brand-yellow">{{ $brand['owner_name'] }}</strong>
                </p>
                <h1 class="mt-3 text-[3.25rem] leading-[0.95] sm:text-7xl lg:text-8xl">
                    {{ $brand['brand_name'] }}
                    <span class="block text-gradient-flow">Berani. Kreatif. Tuntas.</span>
                </h1>
                <p class="mx-auto mt-6 max-w-xl text-base text-neutral-300 sm:text-lg md:mx-0">{{ $brand['intro'] }}</p>
                <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row sm:gap-4 md:justify-start">
                    <a href="#karya" class="btn-primary">Lihat Portofolio <x-icon name="arrow-right" class="size-5" /></a>
                    <a href="#kontak" class="btn-ghost">Hubungi Saya</a>
                </div>
                <a href="{{ route('brand.story') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-neutral-300 transition-all hover:gap-3 hover:text-brand-yellow">
                    <x-icon name="quote" class="size-4 text-brand-yellow" /> Kenali cerita di balik brand <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>
        </div>
    </section>

    {{-- Layanan & karya hanya tampil bila sudah ada data (php artisan db:seed) --}}
    @if (count($services))
    {{-- EMPAT PILAR LAYANAN --}}
    <section id="layanan" x-data class="scroll-mt-20 border-t border-ink-line bg-ink-soft/60">
        <div class="mx-auto max-w-6xl px-4 py-20 sm:px-6">
            <div class="max-w-2xl">
                <h2 class="text-5xl sm:text-6xl">Empat <span class="text-gradient">Layanan</span></h2>
                <p class="mt-3 text-neutral-400">Pilih bidang yang sesuai kebutuhanmu. Setiap layanan punya karya dan penjelasannya sendiri.</p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($services as $service)
                    <x-service-card :service="$service" :href="route('services.show', $service['slug'])" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- KARYA PILIHAN PER LAYANAN (tidak dicampur dalam satu galeri) --}}
    <section id="karya" class="scroll-mt-20 border-t border-ink-line"
             x-data="{
                 tabs: @js(array_column($services, 'slug')),
                 tab: @js($services[0]['slug']),
                 pilih(slug, fokus = false) {
                     this.tab = slug;
                     if (fokus) this.$nextTick(() => document.getElementById('tab-' + slug)?.focus());
                 },
                 geser(arah) {
                     const i = this.tabs.indexOf(this.tab);
                     this.pilih(this.tabs[(i + arah + this.tabs.length) % this.tabs.length], true);
                 },
             }"
             @pilih-layanan.window="pilih($event.detail)">
        <div class="mx-auto max-w-6xl px-4 py-20 sm:px-6">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <h2 class="text-5xl sm:text-6xl">Karya <span class="text-gradient">Pilihan</span></h2>
                    <p class="mt-3 text-neutral-400">Dikelompokkan per layanan supaya kamu langsung melihat yang relevan.</p>
                </div>
            </div>

            {{-- Tab layanan: klik, atau panah kiri/kanan, Home/End saat tab difokus --}}
            <div class="-mx-4 mt-8 flex gap-2 overflow-x-auto px-4 pb-2 sm:mx-0 sm:px-0" role="tablist" aria-label="Pilih layanan"
                 @keydown.arrow-right.prevent="geser(1)" @keydown.arrow-left.prevent="geser(-1)"
                 @keydown.home.prevent="pilih(tabs[0], true)" @keydown.end.prevent="pilih(tabs[tabs.length - 1], true)">
                @foreach ($services as $service)
                    @php($slug = $service['slug'])
                    <button type="button" role="tab" id="tab-{{ $slug }}" aria-controls="panel-{{ $slug }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? 0 : -1 }}"
                            :aria-selected="(tab === @js($slug)).toString()"
                            :tabindex="tab === @js($slug) ? 0 : -1"
                            @click="pilih(@js($slug))"
                            :class="{
                                'bg-gradient-to-r from-brand-red to-brand-yellow text-ink border-transparent': tab === @js($slug),
                                'border-ink-line text-neutral-300 hover:text-white': tab !== @js($slug),
                            }"
                            @class([
                                'shrink-0 rounded-full border px-5 py-2 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-yellow',
                                'bg-gradient-to-r from-brand-red to-brand-yellow text-ink border-transparent' => $loop->first,
                                'border-ink-line text-neutral-300' => ! $loop->first,
                            ])>
                        {{ $service['name'] }}
                    </button>
                @endforeach
            </div>

            @foreach ($services as $service)
                @php($items = $featured[$service['slug']] ?? [])
                <div id="panel-{{ $service['slug'] }}" role="tabpanel" aria-labelledby="tab-{{ $service['slug'] }}" tabindex="0"
                     x-show="tab === @js($service['slug'])" @unless ($loop->first) x-cloak @endunless
                     class="mt-8 focus-visible:outline-none">
                    @if (count($items))
                        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3">
                            @foreach ($items as $project)
                                <x-project-card :project="$project" :service-name="$service['name']" />
                            @endforeach
                        </div>
                        <div class="mt-8 text-center">
                            <a href="{{ route('services.show', $service['slug']) }}#karya-layanan" class="btn-ghost">
                                Lihat semua karya {{ $service['name'] }} <x-icon name="arrow-right" class="size-5" />
                            </a>
                        </div>
                    @else
                        <x-empty-state :icon="$service['icon']" :title="'Karya '.$service['name'].' segera hadir'">
                            Sementara itu, tanyakan contoh karya langsung lewat WhatsApp.
                            <x-slot:actions>
                                <a href="{{ route('services.show', $service['slug']) }}" class="btn-ghost">Tentang {{ $service['name'] }}</a>
                                <a href="#kontak" class="btn-primary">Hubungi Saya</a>
                            </x-slot:actions>
                        </x-empty-state>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- AJAKAN KONTAK --}}
    <section id="kontak" class="scroll-mt-20 border-t border-ink-line">
        <div class="relative mx-auto max-w-6xl overflow-hidden px-4 py-20 sm:px-6">
            {{-- Cahaya di belakang formulir supaya efek kacanya terlihat --}}
            <div class="pointer-events-none absolute top-20 right-0 size-80 rounded-full bg-brand-red/25 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute right-40 bottom-10 size-64 rounded-full bg-brand-yellow/15 blur-3xl" aria-hidden="true"></div>

            <div class="relative grid items-start gap-10 lg:grid-cols-[1fr_1.15fr] lg:gap-14">
                <div class="lg:sticky lg:top-24">
                    <h2 class="text-5xl leading-none sm:text-6xl">Siap <span class="text-gradient">Bekerja Sama?</span></h2>
                    <p class="mt-4 max-w-md text-neutral-300">Ceritakan kebutuhanmu: desain, website, foto, atau kelas belajar. Saya balas secepatnya.</p>

                    <ul class="mt-8 space-y-3" data-no-reveal>
                        <li>
                            <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener"
                               class="group flex items-center gap-4 rounded-2xl p-3 ring-1 ring-ink-line transition hover:bg-white/[0.04] hover:ring-brand-yellow/50">
                                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#25D366] text-ink"><x-icon name="whatsapp" class="size-5" /></span>
                                <span>
                                    <span class="block text-sm text-neutral-400">Paling cepat</span>
                                    <span class="block font-semibold text-white group-hover:text-brand-yellow">Chat WhatsApp · {{ $brand['whatsapp_display'] }}</span>
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ $brand['email_url'] }}"
                               class="group flex items-center gap-4 rounded-2xl p-3 ring-1 ring-ink-line transition hover:bg-white/[0.04] hover:ring-brand-yellow/50">
                                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-white/[0.06] text-white ring-1 ring-white/10"><x-icon name="mail" class="size-5" /></span>
                                <span class="min-w-0">
                                    <span class="block text-sm text-neutral-400">Email</span>
                                    <span class="block truncate font-semibold text-white group-hover:text-brand-yellow">{{ $brand['email'] }}</span>
                                </span>
                            </a>
                        </li>
                    </ul>
                    <p class="mt-6 text-sm text-neutral-400">Atau isi formulir, dan isinya langsung tersusun rapi untuk dikirim.</p>
                </div>

                <x-contact-form :services="$services" :selected="$selectedService" />
            </div>
        </div>
    </section>
</x-layouts.app>
