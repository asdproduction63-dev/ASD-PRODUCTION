<x-layouts.app
    :title="$service['name'].' | ASD Production'"
    :description="$service['short_description']"
    floating-whatsapp="desktop">

    @php
        $image = \App\Support\ServiceImage::page($service['slug']);
        $isClass = $service['slug'] === 'belajar-yuk';
        $rule = $isClass ? 'border-asd-yellow' : 'border-asd-red';
        // Latar putih dan abu bergantian, juga saat ada bagian yang tidak tampil
        $band = 0;
        $tone = function () use (&$band) {
            return $band++ % 2 === 0 ? 'bg-white' : 'bg-asd-mist';
        };
    @endphp

    {{-- Bilah kontak menempel di bawah layar HP --}}
    <x-slot:after>
        <div class="fixed inset-x-0 bottom-0 z-50 border-t border-asd-line-dark bg-asd-ink px-5 py-3 sm:hidden"
             style="padding-bottom: max(0.75rem, env(safe-area-inset-bottom))">
            <div class="flex items-center gap-3">
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary flex-1 px-4">
                    <x-icon name="whatsapp" class="size-5" /> Hubungi via WhatsApp
                </a>
                <a href="{{ $emailUrl }}" class="grid size-[52px] shrink-0 place-items-center rounded-[2px] border border-[#8b8e97] text-white hover:border-white" aria-label="Kirim email tentang {{ $service['name'] }}">
                    <x-icon name="mail" class="size-5" />
                </a>
            </div>
        </div>
    </x-slot:after>

    <x-service-tabs :services="$allServices" :current="$service['slug']" />

    {{-- PEMBUKA --}}
    <section class="bg-asd-ink text-white">
        <div class="asd-container pt-8 pb-[88px]">
            <x-breadcrumb :items="[['label' => 'Layanan', 'href' => route('services.index')], ['label' => $service['name']]]" />
            <div class="grid items-center gap-x-16 gap-y-12 pt-10 lg:grid-cols-2">
                <div class="flex flex-col gap-6">
                    <h1 class="asd-heading-page">{{ $service['name'] }}</h1>
                    <p class="max-w-[34em] text-xl leading-[1.6] text-asd-on-dark-strong">{{ $service['short_description'] }}</p>
                    <div class="flex flex-wrap gap-3">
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
                @if ($image)
                    <figure data-no-reveal>
                        <x-protected-image class="aspect-[4/3] rounded-[6px] [&_img]:object-left-top" eager :src="$image['src']" :alt="$image['alt']" />
                        <figcaption class="pt-2.5 text-[15px] text-asd-on-dark">{{ $image['notice'] }}</figcaption>
                    </figure>
                @endif
            </div>
        </div>
    </section>

    {{-- TENTANG LAYANAN --}}
    <section class="asd-section {{ $tone() }} text-asd-ink">
        <div class="asd-container grid items-start gap-x-[72px] gap-y-10 lg:grid-cols-2">
            <div>
                <h2 class="asd-heading-section">Tentang layanan</h2>
                <div class="space-y-4 pt-5 text-[19px] leading-[1.65] text-asd-muted">
                    @foreach (preg_split('/\R{2,}/', trim($service['description'] ?: $service['short_description'])) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
            @if (count($service['highlights']))
                <div>
                    <h3 class="asd-heading-item pb-3">{{ $isClass ? 'Yang bisa Anda pelajari' : 'Yang bisa Anda pesan' }}</h3>
                    <x-check-list :items="$service['highlights']" />
                </div>
            @endif
        </div>
    </section>

    {{-- COCOK UNTUK + YANG DIDAPAT --}}
    @if (count($extras['audience']) || count($extras['deliverables']))
        <section class="asd-section {{ $tone() }} text-asd-ink">
            <div class="asd-container grid items-start gap-x-[72px] gap-y-12 lg:grid-cols-2">
                @foreach (['Cocok untuk' => $extras['audience'], 'Yang Anda dapat' => $extras['deliverables']] as $title => $items)
                    @if (count($items))
                        <div class="border-t-[3px] pt-5 {{ $rule }}">
                            <h2 class="asd-heading-card pb-4">{{ $title }}</h2>
                            <x-check-list :items="$items" />
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    {{-- JALUR LAYANAN (mis. Belajar Yuk!!: kelas online & private ke rumah) --}}
    @if (count($extras['paths']))
        <section id="jalur" class="asd-section scroll-mt-28 {{ $tone() }} text-asd-ink">
            <div class="asd-container">
                <h2 class="asd-heading-section mb-10">Pilih jalur belajar</h2>
                <div class="grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] gap-x-[72px] gap-y-14">
                    @foreach ($extras['paths'] as $path)
                        @php($hasPage = in_array($path['key'] ?? null, ['online', 'private'], true))
                        <article id="jalur-{{ $path['key'] ?? $loop->iteration }}" class="flex scroll-mt-32 flex-col border-t-[3px] pt-5 {{ $rule }}">
                            <h3 class="asd-heading-card">{{ $path['title'] }}</h3>
                            <p class="pt-3 text-[17px] leading-[1.6] text-asd-muted">{{ $path['text'] }}</p>

                            @if (! empty($path['groups']))
                                <dl class="pt-5">
                                    @foreach ($path['groups'] as $group)
                                        <div class="border-t border-asd-line-strong py-3.5">
                                            <dt class="text-base font-semibold">{{ $group['label'] }}</dt>
                                            <dd class="pt-1 text-[17px] leading-[1.6] text-asd-muted">{{ implode(', ', $group['items']) }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            @endif

                            <x-check-list :items="$path['points']" />
                            @if (! empty($path['note']))
                                <p class="pt-3 text-[15px] leading-[1.5] text-asd-muted">{{ $path['note'] }}</p>
                            @endif
                            <div class="mt-auto flex flex-wrap gap-3 pt-6">
                                @if ($hasPage)
                                    <a href="{{ $path['key'] === 'online' ? route('belajar-yuk').'#kelas' : App\Support\BelajarYukLinks::NGAJI }}" @if ($path['key'] === 'private') target="_blank" rel="noopener" @endif class="btn-learn hover:bg-asd-ink! hover:text-white">
                                        {{ $path['key'] === 'online' ? 'Lihat kelas dan jadwal' : 'Ajukan kelas private' }}
                                    </a>
                                @endif
                                <a href="{{ $path['whatsapp_url'] }}" target="_blank" rel="noopener" class="{{ $hasPage ? 'btn-outline' : 'btn-primary' }}">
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
    <section id="karya-layanan" class="asd-section scroll-mt-28 {{ $tone() }} text-asd-ink">
        <div class="asd-container">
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
                    <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-5">
                        <h2 class="asd-heading-section">Karya {{ $service['name'] }}</h2>

                        <div class="flex flex-wrap items-center gap-3" x-cloak>
                            <div class="flex" role="group" aria-label="Saring karya">
                                @foreach (['all' => 'Semua', 'featured' => 'Karya pilihan'] as $value => $label)
                                    <button type="button" @click="set('filter', @js($value))"
                                            :aria-pressed="filter === @js($value)"
                                            :class="filter === @js($value) ? 'bg-asd-ink text-white' : 'bg-white hover:bg-asd-mist'"
                                            class="min-h-11 border border-asd-ink px-4 text-base font-semibold transition-colors first:rounded-l-[2px] last:rounded-r-[2px] not-first:border-l-0 focus-visible:z-10">{{ $label }}</button>
                                @endforeach
                            </div>
                            <label class="sr-only" for="urut-karya">Urutkan karya</label>
                            <select id="urut-karya" x-model="sort" @change="limit = step"
                                    class="min-h-11 rounded-[2px] border border-asd-field bg-white px-3 text-base font-semibold">
                                <option value="new">Terbaru</option>
                                <option value="old">Terlama</option>
                            </select>
                        </div>
                    </div>

                    <p class="pt-3 text-base text-asd-muted" x-cloak aria-live="polite">
                        Menampilkan <span x-text="Math.min(limit, list.length)"></span> dari <span x-text="list.length"></span> karya
                    </p>

                    <div class="grid grid-cols-[repeat(auto-fill,minmax(min(340px,100%),1fr))] gap-x-7 gap-y-12 pt-8">
                        @foreach ($projects as $project)
                            <x-work-card :work="$project" :badge="$project['is_featured'] ? 'Pilihan' : null"
                                         x-show="shown({{ $loop->index }})" ::style="'order:' + pos({{ $loop->index }})" />
                        @endforeach
                    </div>

                    <div x-show="list.length === 0" x-cloak class="flex flex-col items-start gap-4 border-t border-asd-line-strong pt-6">
                        <h3 class="asd-heading-item">Belum ada karya pilihan</h3>
                        <p class="text-[17px] text-asd-muted">Belum ada karya {{ $service['name'] }} yang ditandai sebagai pilihan.</p>
                        <button type="button" class="btn-outline" @click="set('filter', 'all')">Lihat semua karya</button>
                    </div>

                    <div class="pt-10 text-center" x-show="list.length > limit" x-cloak>
                        <button type="button" class="btn-outline" @click="limit += step">Tampilkan lebih banyak</button>
                    </div>
                </div>
            @else
                <h2 class="asd-heading-section">Karya {{ $service['name'] }} segera hadir</h2>
                <p class="max-w-[34em] pt-4 pb-6 text-lg leading-[1.6] text-asd-muted">Karya untuk layanan ini sedang disiapkan. Sementara itu, minta contoh karya langsung lewat WhatsApp.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary">
                        <x-icon name="whatsapp" class="size-5" /> Minta contoh karya
                    </a>
                    @if (count($otherServices))
                        <a href="{{ route('services.index') }}" class="btn-outline">Lihat layanan lain</a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    {{-- PROSES KERJA --}}
    <section class="asd-section {{ $tone() }} text-asd-ink">
        <div class="asd-container">
            <h2 class="asd-heading-section mb-10">Cara kerjanya</h2>
            <ol class="grid grid-cols-[repeat(auto-fit,minmax(min(260px,100%),1fr))] gap-8">
                @foreach ($extras['process'] as $step)
                    <li class="border-t-[3px] pt-5 {{ $rule }}">
                        <h3 class="asd-heading-item">{{ $loop->iteration }}. {{ $step['title'] }}</h3>
                        <p class="pt-2 text-[17px] leading-[1.6] text-asd-muted">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- FAQ --}}
    @if (count($extras['faqs']))
        <section class="asd-section {{ $tone() }} text-asd-ink">
            <div class="asd-container grid items-start gap-x-[72px] gap-y-9 lg:grid-cols-2">
                <h2 class="asd-heading-section">Pertanyaan umum</h2>
                <x-faq-list :items="$extras['faqs']" />
            </div>
        </section>
    @endif

    {{-- AJAKAN KONTAK --}}
    <section class="asd-section {{ $tone() }} text-asd-ink">
        <div class="asd-container grid items-center gap-x-[72px] gap-y-8 lg:grid-cols-2">
            <div>
                <h2 class="asd-heading-section">Butuh {{ $service['name'] }}?</h2>
                <p class="pt-4 text-lg leading-[1.6] text-asd-muted">Ceritakan kebutuhan Anda lewat WhatsApp, email, atau formulir kontak.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary">
                    <x-icon name="whatsapp" class="size-5" /> Chat WhatsApp
                </a>
                {{-- Formulir di halaman Kontak, dengan layanan ini sudah terpilih --}}
                <a href="{{ route('contact', ['layanan' => $service['slug']]) }}#kontak" class="btn-outline">Isi formulir</a>
                <a href="{{ $emailUrl }}" class="btn-outline">Kirim email</a>
            </div>
        </div>
    </section>

    {{-- LAYANAN LAIN --}}
    @if (count($otherServices))
        <section class="asd-section {{ $tone() }} text-asd-ink">
            <div class="asd-container">
                <h2 class="asd-heading-section mb-10">Layanan lain</h2>
                <div class="grid grid-cols-[repeat(auto-fit,minmax(min(260px,100%),1fr))] gap-6">
                    @foreach ($otherServices as $other)
                        <x-service-card :service="$other" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
