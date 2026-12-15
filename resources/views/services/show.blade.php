<x-layouts.app
    :title="$service['name'].' | ASD Production'"
    :description="$service['short_description']"
    floating-whatsapp="desktop">

    {{-- Bilah kontak menempel di bawah layar HP --}}
    <x-slot:after>
        <div class="fixed inset-x-0 bottom-0 z-50 border-t border-ink-line bg-ink/95 px-4 py-3 backdrop-blur sm:hidden"
             style="padding-bottom: max(0.75rem, env(safe-area-inset-bottom))">
            <div class="flex items-center gap-3">
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary flex-1 py-2.5">
                    <x-icon name="whatsapp" class="size-5" /> Hubungi via WhatsApp
                </a>
                <a href="{{ $emailUrl }}" class="grid size-11 shrink-0 place-items-center rounded-full border border-neutral-600 text-white hover:border-brand-yellow hover:text-brand-yellow" aria-label="Kirim email tentang {{ $service['name'] }}">
                    <x-icon name="mail" class="size-5" />
                </a>
            </div>
        </div>
    </x-slot:after>

    <x-service-tabs :services="$allServices" :current="$service['slug']" />

    {{-- HERO LAYANAN --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[28rem] rounded-full bg-brand-red/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-48 -left-32 size-[24rem] rounded-full bg-brand-yellow/10 blur-3xl" aria-hidden="true"></div>
        {{-- Ikon layanan besar & samar sebagai latar --}}
        <div class="pointer-events-none absolute top-1/2 right-[-4rem] hidden -translate-y-1/2 text-white/[0.04] md:block" aria-hidden="true">
            <x-icon :name="$service['icon']" class="size-[26rem]" stroke-width="1" />
        </div>
        {{-- Garis gradien merah–kuning sebagai batas bawah hero --}}
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-brand-red to-brand-yellow" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-6xl px-4 py-14 sm:px-6 md:py-20">
            <x-breadcrumb :items="[['label' => 'Layanan', 'href' => route('services.index')], ['label' => $service['name']]]" />

            <div class="mt-6 flex flex-col gap-6 md:flex-row md:items-center md:gap-8">
                <div class="grid size-16 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-brand-red to-brand-yellow text-ink sm:size-20">
                    @if ($service['icon_url'])
                        <img src="{{ $service['icon_url'] }}" alt="" class="size-10 object-contain">
                    @else
                        <x-icon :name="$service['icon']" class="size-8 sm:size-10" />
                    @endif
                </div>
                <div>
                    <h1 class="text-6xl leading-none sm:text-7xl">{{ $service['name'] }}</h1>
                    <p class="mt-3 max-w-2xl text-lg text-neutral-300">{{ $service['short_description'] }}</p>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:gap-4">
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary">
                    <x-icon name="whatsapp" class="size-5" /> Konsultasi via WhatsApp
                </a>
                @if (count($extras['paths']))
                    <a href="#jalur" class="btn-ghost">Pilih jalur belajar</a>
                @elseif (count($projects))
                    <a href="#karya-layanan" class="btn-ghost">Lihat {{ count($projects) }} karya</a>
                @endif
            </div>
        </div>
    </section>

    {{-- TENTANG LAYANAN --}}
    <section class="mx-auto grid max-w-6xl gap-10 px-4 py-16 sm:px-6 md:grid-cols-[1.4fr_1fr] md:gap-14">
        <div>
            <h2 class="text-4xl sm:text-5xl">Tentang <span class="text-gradient">Layanan</span></h2>
            <div class="mt-4 space-y-4 text-neutral-300">
                @foreach (preg_split('/\R{2,}/', trim($service['description'] ?: $service['short_description'])) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            @if (count($service['highlights']))
                <ul class="mt-6 flex flex-wrap gap-3">
                    @foreach ($service['highlights'] as $point)
                        <li class="flex items-center gap-3 rounded-full border border-ink-line bg-ink-soft px-4 py-2.5 text-sm font-medium text-neutral-200">
                            <span class="size-2 shrink-0 rounded-full bg-gradient-to-br from-brand-red to-brand-yellow" aria-hidden="true"></span>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        @if (count($extras['audience']) || count($extras['deliverables']))
            <div class="space-y-6">
                @if (count($extras['audience']))
                    <aside class="rounded-2xl border border-ink-line bg-ink-soft p-6">
                        <h2 class="text-3xl">Cocok untuk</h2>
                        <ul class="mt-4 space-y-3 text-sm text-neutral-300">
                            @foreach ($extras['audience'] as $who)
                                <li class="flex gap-3">
                                    <x-icon name="check" class="mt-0.5 size-4 shrink-0 text-brand-yellow" />
                                    <span>{{ $who }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </aside>
                @endif

                @if (count($extras['deliverables']))
                    <aside class="rounded-2xl bg-gradient-to-br from-brand-red to-brand-yellow p-px">
                        <div class="rounded-[calc(1rem-1px)] bg-ink p-6">
                            <h2 class="text-3xl">Yang kamu <span class="text-gradient">dapat</span></h2>
                            <ul class="mt-4 space-y-3 text-sm text-neutral-300">
                                @foreach ($extras['deliverables'] as $item)
                                    <li class="flex gap-3">
                                        <x-icon name="check" class="mt-0.5 size-4 shrink-0 text-brand-yellow" />
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </aside>
                @endif
            </div>
        @endif
    </section>

    {{-- JALUR LAYANAN (mis. Belajar Yuk!!: kelas online & private ke rumah) --}}
    @if (count($extras['paths']))
        <section id="jalur" class="scroll-mt-36 border-t border-ink-line bg-ink-soft/60">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
                <h2 class="text-4xl sm:text-5xl">Pilih <span class="text-gradient">Jalurmu</span></h2>
                <div @class(['mt-8 grid gap-6', 'md:grid-cols-2' => count($extras['paths']) === 2, 'md:grid-cols-3' => count($extras['paths']) >= 3])>
                    @foreach ($extras['paths'] as $path)
                        <article id="jalur-{{ $path['key'] ?? $loop->iteration }}" class="flex scroll-mt-36 flex-col rounded-3xl border border-ink-line bg-ink p-6 sm:p-8">
                            <div class="flex items-center gap-4">
                                <div class="grid size-12 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-red to-brand-yellow text-ink">
                                    <x-icon :name="$path['icon']" />
                                </div>
                                <h3 class="text-3xl leading-none sm:text-4xl">{{ $path['title'] }}</h3>
                            </div>
                            <p class="mt-4 text-neutral-300">{{ $path['text'] }}</p>

                            @foreach ($path['groups'] ?? [] as $group)
                                <div class="mt-5">
                                    <p class="text-xs font-semibold tracking-[0.2em] text-brand-yellow uppercase">{{ $group['label'] }}</p>
                                    <ul class="mt-2 flex flex-wrap gap-2">
                                        @foreach ($group['items'] as $item)
                                            <li class="rounded-full border border-ink-line bg-ink-soft px-3 py-1 text-sm text-neutral-200">{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach

                            <ul class="mt-5 space-y-2 text-sm text-neutral-300">
                                @foreach ($path['points'] as $point)
                                    <li class="flex gap-3">
                                        <x-icon name="check" class="mt-0.5 size-4 shrink-0 text-brand-yellow" />
                                        {{ $point }}
                                    </li>
                                @endforeach
                            </ul>
                            @if (! empty($path['note']))
                                <p class="mt-4 text-xs text-neutral-400">{{ $path['note'] }}</p>
                            @endif
                            <div class="mt-auto flex flex-col gap-3 pt-6 sm:flex-row sm:flex-wrap">
                                @if (($path['key'] ?? null) === 'online')
                                    <a href="{{ route('courses.index') }}" class="btn-primary w-full sm:w-auto">
                                        <x-icon name="search" class="size-5" /> Lihat daftar kelas
                                    </a>
                                @elseif (($path['key'] ?? null) === 'private')
                                    <a href="{{ route('courses.private') }}" class="btn-primary w-full sm:w-auto">
                                        <x-icon name="home" class="size-5" /> Ajukan kelas private
                                    </a>
                                @endif
                                <a href="{{ $path['whatsapp_url'] }}" target="_blank" rel="noopener"
                                   @class(['w-full sm:w-auto', 'btn-ghost' => in_array($path['key'] ?? null, ['online', 'private'], true), 'btn-primary' => ! in_array($path['key'] ?? null, ['online', 'private'], true)])>
                                    <x-icon name="whatsapp" class="size-5" /> Tanya via WhatsApp <span class="sr-only">untuk {{ $path['title'] }}</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- KARYA LAYANAN INI --}}
    <section id="karya-layanan" class="scroll-mt-36 border-t border-ink-line">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
            @if (count($projects))
                {{--
                    Filter, urutan, dan "tampilkan lebih banyak" berjalan di browser (Alpine).
                    Tanpa JavaScript semua karya tetap tampil.
                --}}
                <div x-data="{
                        items: @js(collect($projects)->map(fn ($p, $i) => ['i' => $i, 'featured' => (bool) $p['is_featured'], 'year' => (int) $p['year']])->values()),
                        filter: 'all',
                        sort: 'new',
                        step: 6,
                        limit: 6,
                        get list() {
                            const rows = this.items.filter(r => this.filter === 'all' || r.featured);
                            return rows.sort((a, b) => this.sort === 'new' ? (b.year - a.year || a.i - b.i) : (a.year - b.year || a.i - b.i));
                        },
                        pos(i) { return this.list.findIndex(r => r.i === i); },
                        shown(i) { const p = this.pos(i); return p !== -1 && p < this.limit; },
                        set(key, value) { this[key] = value; this.limit = this.step; },
                     }">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <h2 class="text-4xl sm:text-5xl">Karya <span class="text-gradient">{{ $service['name'] }}</span></h2>

                        <div class="flex flex-wrap items-center gap-2" x-cloak>
                            <div class="flex rounded-full border border-ink-line p-1" role="group" aria-label="Saring karya">
                                @foreach (['all' => 'Semua', 'featured' => 'Karya pilihan'] as $value => $label)
                                    <button type="button" @click="set('filter', @js($value))"
                                            :aria-pressed="filter === @js($value)"
                                            :class="filter === @js($value) ? 'bg-gradient-to-r from-brand-red to-brand-yellow text-ink' : 'text-neutral-300 hover:text-white'"
                                            class="rounded-full px-4 py-1.5 text-sm font-semibold transition">{{ $label }}</button>
                                @endforeach
                            </div>
                            <label class="sr-only" for="urut-karya">Urutkan karya</label>
                            <select id="urut-karya" x-model="sort" @change="limit = step"
                                    class="rounded-full border border-ink-line bg-ink px-4 py-2 text-sm font-semibold text-neutral-200 focus:border-brand-yellow focus:outline-none">
                                <option value="new">Terbaru</option>
                                <option value="old">Terlama</option>
                            </select>
                        </div>
                    </div>

                    <p class="mt-3 text-sm text-neutral-400" x-cloak aria-live="polite">
                        Menampilkan <span x-text="Math.min(limit, list.length)"></span> dari <span x-text="list.length"></span> karya
                    </p>

                    <div class="mt-6 grid gap-6 sm:grid-cols-2 md:grid-cols-3">
                        @foreach ($projects as $project)
                            <x-project-card :project="$project" :service-name="$service['name']"
                                            x-show="shown({{ $loop->index }})" ::style="'order:' + pos({{ $loop->index }})" />
                        @endforeach
                    </div>

                    <x-empty-state x-show="list.length === 0" x-cloak class="mt-6" icon="search" title="Belum ada karya pilihan">
                        Belum ada karya {{ $service['name'] }} yang ditandai sebagai pilihan.
                        <x-slot:actions>
                            <button type="button" class="btn-ghost" @click="set('filter', 'all')">Lihat semua karya</button>
                        </x-slot:actions>
                    </x-empty-state>

                    <div class="mt-8 text-center" x-show="list.length > limit" x-cloak>
                        <button type="button" class="btn-ghost" @click="limit += step">Tampilkan lebih banyak</button>
                    </div>
                </div>
            @else
                <h2 class="text-4xl sm:text-5xl">Karya <span class="text-gradient">{{ $service['name'] }}</span></h2>
                <x-empty-state class="mt-8" :icon="$service['icon']" :title="'Karya '.$service['name'].' segera hadir'">
                    Karya untuk layanan ini sedang disiapkan. Sementara itu, minta contoh karya langsung lewat WhatsApp.
                    <x-slot:actions>
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary">
                            <x-icon name="whatsapp" class="size-5" /> Minta contoh karya
                        </a>
                        @if (count($otherServices))
                            <a href="{{ route('services.index') }}" class="btn-ghost">Lihat layanan lain</a>
                        @endif
                    </x-slot:actions>
                </x-empty-state>
            @endif
        </div>
    </section>

    {{-- PROSES KERJA --}}
    <section class="border-t border-ink-line bg-ink-soft/60">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
            <h2 class="text-4xl sm:text-5xl">Cara <span class="text-gradient">Kerjanya</span></h2>
            <ol class="relative mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Garis penghubung antar-langkah (desktop) --}}
                <div class="pointer-events-none absolute inset-x-8 top-1/2 hidden h-px -translate-y-1/2 bg-gradient-to-r from-brand-red via-brand-yellow to-brand-red/0 lg:block" aria-hidden="true"></div>
                @foreach ($extras['process'] as $step)
                    <li class="relative rounded-2xl border border-ink-line bg-ink p-6 transition hover:border-brand-yellow/60">
                        <span class="font-display text-5xl leading-none text-gradient">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-3 font-sans text-lg font-semibold tracking-normal">{{ $step['title'] }}</h3>
                        <p class="mt-1 text-sm text-neutral-400">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- FAQ --}}
    @if (count($extras['faqs']))
        <section class="border-t border-ink-line">
            <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6">
                <h2 class="text-4xl sm:text-5xl">Pertanyaan <span class="text-gradient">Umum</span></h2>
                <div class="mt-8 divide-y divide-ink-line rounded-2xl border border-ink-line">
                    @foreach ($extras['faqs'] as $faq)
                        <details class="group p-5 [&_summary::-webkit-details-marker]:hidden">
                            <summary class="flex cursor-pointer items-center justify-between gap-4 font-semibold text-white">
                                {{ $faq['q'] }}
                                <span class="text-brand-yellow transition group-open:rotate-45" aria-hidden="true">+</span>
                            </summary>
                            <p class="mt-3 text-sm text-neutral-400">{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- AJAKAN KONTAK --}}
    <section class="border-t border-ink-line">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
            <div class="rounded-3xl bg-gradient-to-br from-brand-red to-brand-yellow p-px">
                <div class="rounded-[calc(1.5rem-1px)] bg-ink px-6 py-12 text-center sm:px-12">
                    <h2 class="text-4xl sm:text-5xl">Butuh <span class="text-gradient">{{ $service['name'] }}?</span></h2>
                    <p class="mx-auto mt-3 max-w-xl text-neutral-300">Ceritakan kebutuhanmu lewat WhatsApp, email, atau formulir kontak.</p>
                    <div class="mt-6 flex flex-col flex-wrap justify-center gap-3 sm:flex-row sm:gap-4">
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary">
                            <x-icon name="whatsapp" class="size-5" /> Chat WhatsApp
                        </a>
                        {{-- Formulir di beranda, dengan layanan ini sudah terpilih --}}
                        <a href="{{ route('contact', ['layanan' => $service['slug']]) }}#kontak" class="btn-ghost">
                            <x-icon name="chat" class="size-5" /> Isi formulir
                        </a>
                        <a href="{{ $emailUrl }}" class="btn-ghost">
                            <x-icon name="mail" class="size-5" /> Kirim email
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- LAYANAN LAIN --}}
    @if (count($otherServices))
        <section class="border-t border-ink-line">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
                <h2 class="text-3xl sm:text-4xl">Layanan Lain</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($otherServices as $other)
                        <x-service-card :service="$other" :href="$other['url']" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
