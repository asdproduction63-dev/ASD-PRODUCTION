<x-layouts.app
    title="Kelas Online Belajar Yuk!! | ASD Production"
    description="Daftar kelas online Belajar Yuk!!: agama & Al-Qur'an (mengaji, tahsin, hafalan) dan akademik (matematika, IPA, bahasa Inggris). Saring per kategori dan jenjang.">

    @php
        // Data ringkas untuk penyaring di browser (Alpine).
        $filterData = array_map(fn ($c) => ['category' => $c['category_slug'], 'level' => $c['level']], $courses);
        $matches = fn ($c) => (! $activeCategory || $c['category_slug'] === $activeCategory) && (! $activeLevel || $c['level'] === $activeLevel);
        $initialCount = count(array_filter($courses, $matches));
    @endphp

    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[28rem] rounded-full bg-brand-red/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-40 -left-32 size-[24rem] rounded-full bg-brand-yellow/10 blur-3xl" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-brand-red to-brand-yellow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-20">
            <x-breadcrumb :items="[
                ['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')],
                ['label' => 'Kelas Online'],
            ]" />
            <h1 class="mt-4 text-6xl leading-none sm:text-7xl">Kelas Online <span class="text-gradient-flow">Belajar Yuk!!</span></h1>
            <p class="mt-5 max-w-2xl text-lg text-neutral-300">
                Pilih kategori, lalu temukan kelas yang cocok: agama &amp; Al-Qur'an untuk mengaji, tahsin, dan hafalan, atau akademik untuk pelajaran sekolah.
            </p>
            <a href="{{ $privateUrl }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand-yellow transition-all hover:gap-3">
                <x-icon name="home" class="size-4" /> Butuh guru datang ke rumah? Lihat kelas private <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>
    </section>

    <div x-data="{
            category: @js($activeCategory),
            level: @js($activeLevel),
            items: @js($filterData),
            get count() {
                return this.items.filter(c => (! this.category || this.category === c.category) && (! this.level || this.level === c.level)).length;
            },
            set(key, value) {
                this[key] = value;
                const url = new URL(window.location);
                const param = key === 'category' ? 'kategori' : 'jenjang';
                value ? url.searchParams.set(param, value) : url.searchParams.delete(param);
                history.replaceState(null, '', url);
            },
            reset() {
                this.set('category', null);
                this.set('level', null);
            },
         }">

        {{-- PENYARING --}}
        <div class="sticky top-16 z-30 border-b border-ink-line bg-ink/85 backdrop-blur-xl">
            <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between">
                <nav aria-label="Saring kategori kelas" class="-mx-4 overflow-x-auto px-4 [scrollbar-width:none] sm:mx-0 sm:px-0 [&::-webkit-scrollbar]:hidden">
                    <ul class="flex gap-2">
                        @foreach ($categories as $cat)
                            @php $href = route('courses.index', array_filter(['kategori' => $cat['slug'], 'jenjang' => $activeLevel])); @endphp
                            <li class="shrink-0">
                                <a href="{{ $href }}"
                                   @click.prevent="set('category', @js($cat['slug']))"
                                   @if ($activeCategory === $cat['slug']) aria-current="true" @endif
                                   :aria-current="category === @js($cat['slug']) ? 'true' : null"
                                   @class([
                                       'inline-flex h-10 items-center gap-2 rounded-full px-4 text-sm font-semibold transition duration-300',
                                       'glass-pill text-white' => $activeCategory === $cat['slug'],
                                       'text-neutral-300 ring-1 ring-ink-line hover:text-white hover:ring-brand-yellow/50' => $activeCategory !== $cat['slug'],
                                   ])
                                   :class="{
                                       'glass-pill text-white ring-0': category === @js($cat['slug']),
                                       'text-neutral-300 ring-1 ring-ink-line hover:text-white hover:ring-brand-yellow/50': category !== @js($cat['slug']),
                                   }">
                                    <x-icon :name="$cat['icon']" class="size-4" />
                                    {{ $cat['label'] }}
                                    <span class="rounded-full bg-white/10 px-2 py-0.5 text-xs">{{ $cat['count'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div class="flex items-center gap-2 text-sm">
                    <label for="filter-jenjang" class="text-neutral-400">Jenjang</label>
                    {{-- Tanpa JS: pilih jenjang lalu kirim form; dengan JS: langsung tersaring --}}
                    <form action="{{ route('courses.index') }}" method="get" class="flex items-center gap-2">
                        @if ($activeCategory)
                            <input type="hidden" name="kategori" value="{{ $activeCategory }}" :value="category ?? ''" :disabled="! category">
                        @endif
                        <select id="filter-jenjang" name="jenjang"
                                x-model="level" @change="set('level', $event.target.value || null)"
                                class="h-10 rounded-full border-0 bg-white/[0.06] py-0 pr-9 pl-4 text-sm font-semibold text-white ring-1 ring-ink-line focus:ring-2 focus:ring-brand-yellow">
                            <option value="" class="bg-ink">Semua jenjang</option>
                            @foreach ($levels as $lvl)
                                <option value="{{ $lvl }}" class="bg-ink" @selected($activeLevel === $lvl)>{{ $lvl }}</option>
                            @endforeach
                        </select>
                        <noscript><button type="submit" class="btn-ghost px-4 py-2 text-sm">Terapkan</button></noscript>
                    </form>
                </div>
            </div>
        </div>

        {{-- DAFTAR KELAS --}}
        <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 md:py-16" aria-labelledby="judul-daftar-kelas">
            <h2 id="judul-daftar-kelas" class="sr-only">Daftar kelas</h2>
            <p class="text-sm text-neutral-400" aria-live="polite">
                Menampilkan <span class="font-semibold text-white" x-text="count">{{ $initialCount }}</span> kelas
            </p>

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($courses as $course)
                    {{-- Kondisi ditulis langsung (bukan lewat method) agar Alpine mencatat ketergantungannya
                         pada category/level. Tanpa x-transition: kartu langsung tampil/hilang. --}}
                    <article x-show="(! category || category === @js($course['category_slug'])) && (! level || level === @js($course['level']))"
                             @unless ($matches($course)) style="display: none" @endunless
                             data-kategori="{{ $course['category_slug'] }}"
                             class="group relative flex flex-col overflow-hidden rounded-3xl border border-ink-line bg-ink-soft p-6 transition duration-300 hover:-translate-y-1 hover:border-brand-red/70 hover:shadow-[0_20px_50px_-25px_rgba(231,0,0,0.55)]">
                        <div class="flex items-center justify-between gap-3">
                            <span @class([
                                'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold',
                                'bg-brand-red/15 text-brand-red ring-1 ring-brand-red/30' => $course['category'] === 'agama_quran',
                                'bg-brand-yellow/10 text-brand-yellow ring-1 ring-brand-yellow/30' => $course['category'] === 'akademik',
                            ])>
                                <x-icon :name="$course['category'] === 'agama_quran' ? 'book' : 'pen'" class="size-3.5" />
                                {{ $course['category_label'] }}
                            </span>
                            <span class="text-xs font-semibold tracking-widest text-neutral-400 uppercase">{{ $course['subject'] }}</span>
                        </div>

                        <h3 class="mt-4 text-3xl leading-none">
                            <a href="{{ $course['url'] }}" class="transition hover:text-brand-yellow">{{ $course['title'] }}</a>
                        </h3>
                        <p class="mt-3 text-sm text-neutral-400">{{ $course['description'] }}</p>

                        <dl data-no-reveal class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3 border-t border-ink-line pt-4 text-sm">
                            <div><dt class="text-xs text-neutral-400">Jenjang</dt><dd class="font-semibold text-white">{{ $course['level'] }}</dd></div>
                            <div><dt class="text-xs text-neutral-400">Durasi sesi</dt><dd class="font-semibold text-white">{{ $course['session_duration_minutes'] }} menit</dd></div>
                            <div class="col-span-2"><dt class="text-xs text-neutral-400">Jadwal</dt><dd class="font-semibold text-white">{{ $course['schedule_note'] }}</dd></div>
                        </dl>

                        <div class="mt-auto flex flex-col gap-4 pt-6">
                            {{-- Harga memakai font isi, bukan Bebas Neue (huruf kapital semua: "Rp" akan jadi "RP") --}}
                            <x-course-price :price="$course['price']" caption class="block" />
                            <div class="grid grid-cols-2 gap-2" data-no-reveal>
                                <a href="{{ $course['url'] }}" class="btn-ghost px-4 py-2.5 text-sm">
                                    Detail <span class="sr-only">kelas {{ $course['title'] }}</span>
                                </a>
                                <a href="{{ $course['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary px-4 py-2.5 text-sm">
                                    <x-icon name="whatsapp" class="size-4" /> Daftar <span class="sr-only">kelas {{ $course['title'] }}</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Tidak ada hasil --}}
            <div x-show="count === 0" @if ($initialCount > 0) style="display: none" @endif>
                <x-empty-state class="mt-6" icon="search" title="Belum ada kelas untuk pilihan ini">
                    Coba kategori atau jenjang lain, atau tanyakan kelas yang kamu butuhkan lewat WhatsApp.
                    <x-slot:actions>
                        <a href="{{ route('courses.index') }}" @click.prevent="reset()" class="btn-ghost py-2 text-sm">Tampilkan semua kelas</a>
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary py-2 text-sm">
                            <x-icon name="whatsapp" class="size-4" /> Tanya via WhatsApp
                        </a>
                    </x-slot:actions>
                </x-empty-state>
            </div>
        </section>
    </div>

    {{-- KELAS PRIVATE --}}
    <section class="border-t border-ink-line bg-ink-soft/40">
        <div class="mx-auto flex max-w-6xl flex-col items-start gap-6 px-4 py-14 sm:px-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-4xl leading-none sm:text-5xl">Lebih suka belajar <span class="text-gradient">di rumah?</span></h2>
                <p class="mt-3 max-w-xl text-neutral-300">Kelas private: guru datang langsung ke rumah siswa, dengan mata pelajaran dan jadwal yang disepakati bersama.</p>
            </div>
            <a href="{{ $privateUrl }}" class="btn-ghost shrink-0">
                <x-icon name="home" class="size-5" /> Lihat kelas private
            </a>
        </div>
    </section>
</x-layouts.app>
