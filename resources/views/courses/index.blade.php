<x-layouts.app
    title="Kelas Online Belajar Yuk!! | ASD Production"
    description="Daftar kelas online Belajar Yuk!!: agama & Al-Qur'an (mengaji, tahsin, hafalan) dan akademik (matematika, IPA, bahasa Inggris). Saring per kategori dan jenjang.">

    @php
        // Data ringkas untuk penyaring di browser (Alpine).
        $filterData = array_map(fn ($c) => ['category' => $c['category_slug'], 'level' => $c['level']], $courses);
        $matches = fn ($c) => (! $activeCategory || $c['category_slug'] === $activeCategory) && (! $activeLevel || $c['level'] === $activeLevel);
        $initialCount = count(array_filter($courses, $matches));
    @endphp

    <x-page-opener learn :crumbs="[['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')], ['label' => 'Kelas online']]"
        heading="Kelas online Belajar Yuk!!"
        lead="Pilih kategori, lalu temukan kelas yang cocok: agama & Al-Qur'an untuk mengaji, tahsin, dan hafalan, atau akademik untuk pelajaran sekolah." />

    <section class="bg-white pt-14 pb-24 text-asd-ink" aria-labelledby="judul-daftar-kelas">
    <div class="asd-container" x-data="{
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

        <h2 id="judul-daftar-kelas" class="sr-only">Daftar kelas</h2>

        {{-- PENYARING: tanpa JavaScript tetap bekerja lewat alamat (?kategori=&jenjang=) --}}
        <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-5">
            <nav aria-label="Saring kategori kelas">
                <ul class="flex flex-wrap gap-2.5">
                    @foreach ($categories as $cat)
                        <li>
                            <a href="{{ route('courses.index', array_filter(['kategori' => $cat['slug'], 'jenjang' => $activeLevel])) }}"
                               @click.prevent="set('category', @js($cat['slug']))"
                               @if ($activeCategory === $cat['slug']) aria-current="true" @endif
                               :aria-current="category === @js($cat['slug']) ? 'true' : null"
                               class="inline-flex min-h-[46px] items-center gap-2 rounded-[2px] border border-asd-ink px-5 py-2.5 text-[17px] font-semibold transition-colors not-aria-[current=true]:hover:bg-asd-mist aria-[current=true]:bg-asd-ink aria-[current=true]:text-white">{{ $cat['label'] }} <span class="font-normal">{{ $cat['count'] }}</span></a>
                        </li>
                    @endforeach
                </ul>
            </nav>
            <form action="{{ route('courses.index') }}" method="get" class="flex items-center gap-3">
                @if ($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}" :value="category ?? ''" :disabled="! category">
                @endif
                <label for="filter-jenjang" class="text-base font-semibold">Jenjang</label>
                <select id="filter-jenjang" name="jenjang" x-model="level" @change="set('level', $event.target.value || null)" class="asd-field w-auto!">
                    <option value="">Semua jenjang</option>
                    @foreach ($levels as $lvl)
                        <option value="{{ $lvl }}" @selected($activeLevel === $lvl)>{{ $lvl }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="btn-outline">Terapkan</button></noscript>
            </form>
        </div>
        <p class="pt-5 pb-5 text-base text-asd-muted" aria-live="polite">Menampilkan <span class="font-semibold text-asd-ink" x-text="count">{{ $initialCount }}</span> kelas</p>

        {{-- DAFTAR KELAS --}}
        <div class="border-t-2 border-asd-ink">
            @foreach ($courses as $course)
                {{-- Kondisi ditulis langsung (bukan lewat method) agar Alpine mencatat ketergantungannya pada category/level --}}
                <x-course-row :course="$course" describe
                    x-show="(! category || category === '{{ $course['category_slug'] }}') && (! level || level === '{{ $course['level'] }}')"
                    :style="$matches($course) ? null : 'display: none'"
                    data-kategori="{{ $course['category_slug'] }}">
                    <x-arrow-link :href="$course['url']">Detail <span class="sr-only">kelas {{ $course['title'] }}</span></x-arrow-link>
                    <x-arrow-link :href="$course['whatsapp_url']" target="_blank" rel="noopener">Daftar <span class="sr-only">kelas {{ $course['title'] }} lewat WhatsApp</span></x-arrow-link>
                </x-course-row>
            @endforeach
        </div>

        <div x-show="count === 0" @if ($initialCount > 0) style="display: none" @endif>
            <h3 class="asd-heading-card pt-8">Belum ada kelas untuk pilihan ini</h3>
            <p class="pt-3 pb-6 text-[17px] leading-[1.6] text-asd-muted">Coba kategori atau jenjang lain, atau tanyakan kelas yang Anda butuhkan lewat WhatsApp.</p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary"><x-icon name="whatsapp" class="size-5" /> Tanya via WhatsApp</a>
                <a href="{{ route('courses.index') }}" @click.prevent="reset()" class="btn-outline">Tampilkan semua kelas</a>
            </div>
        </div>
    </div>
    </section>

    {{-- KELAS PRIVATE --}}
    <section class="bg-asd-mist py-[72px] text-asd-ink">
        <div class="asd-container flex flex-wrap items-center justify-between gap-x-10 gap-y-6">
            <div class="max-w-[640px]">
                <h2 class="asd-heading-section">Lebih suka belajar di rumah?</h2>
                <p class="pt-4 text-lg leading-[1.6] text-asd-muted">Kelas private: guru datang langsung ke rumah siswa, dengan mata pelajaran dan jadwal yang disepakati bersama.</p>
            </div>
            <a href="{{ $privateUrl }}" class="btn-outline">Lihat kelas private</a>
        </div>
    </section>
</x-layouts.app>
