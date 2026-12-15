<x-layouts.app
    title="Belajar Yuk!! | Kelas Mengaji & Akademik | ASD Production"
    description="Belajar Yuk!! dari ASD Production: kelas online agama & Al-Qur'an serta akademik, atau kelas private dengan guru datang ke rumah siswa.">

    {{-- HERO + DUA JALUR --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[30rem] rounded-full bg-brand-red/25 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-40 -left-32 size-[26rem] rounded-full bg-brand-yellow/15 blur-3xl" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-brand-red to-brand-yellow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-6xl px-4 py-14 sm:px-6 md:py-20">
            <x-breadcrumb :items="[['label' => 'Belajar Yuk!!']]" />
            <p class="mt-6 inline-flex items-center gap-2 rounded-full bg-white/[0.05] px-3 py-1 text-xs font-semibold tracking-widest text-brand-yellow uppercase ring-1 ring-white/10">
                <x-icon name="book" class="size-4" /> Layanan belajar ASD Production
            </p>
            <h1 class="mt-4 text-7xl leading-[0.9] sm:text-8xl">Belajar <span class="text-gradient-flow">Yuk!!</span></h1>
            <p class="mt-5 max-w-2xl text-lg text-neutral-300">
                Kelas agama &amp; Al-Qur'an dan akademik. Belajar bersama secara online, atau guru datang langsung ke rumah siswa.
            </p>
            <a href="{{ $akademikUrl }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand-yellow transition-all hover:gap-3">
                Sudah jadi peserta? Masuk area belajar <x-icon name="arrow-right" class="size-4" />
            </a>

            <ul class="mt-10 grid gap-5 md:grid-cols-2">
                <li>
                    <a href="{{ $akademikUrl }}" target="_blank" rel="noopener" class="group glass-panel relative flex h-full flex-col rounded-3xl p-7 transition duration-300 hover:-translate-y-1">
                        <span class="grid size-14 place-items-center rounded-2xl bg-gradient-to-br from-brand-red to-brand-yellow text-ink"><x-icon name="book" class="size-7" /></span>
                        <span class="mt-6 font-display text-4xl leading-none text-white">Kelas Online</span>
                        <span class="mt-2 text-neutral-300">Belajar berkelompok dengan jadwal tetap. Pilih kelas, lalu daftar.</span>
                        <span class="mt-6 inline-flex items-center gap-2 font-semibold text-brand-yellow transition-all group-hover:gap-3">
                            Lihat {{ $courseCount }} kelas <x-icon name="arrow-right" class="size-5" />
                        </span>
                    </a>
                </li>
                <li>
                    <a href="{{ $ngajiUrl }}" target="_blank" rel="noopener" class="group glass-panel relative flex h-full flex-col rounded-3xl p-7 transition duration-300 hover:-translate-y-1">
                        <span class="grid size-14 place-items-center rounded-2xl bg-white/[0.08] text-white ring-1 ring-white/15"><x-icon name="home" class="size-7" /></span>
                        <span class="mt-6 font-display text-4xl leading-none text-white">Guru ke Rumah</span>
                        <span class="mt-2 text-neutral-300">Kelas private: mata pelajaran dan jadwal menyesuaikan kebutuhan siswa.</span>
                        <span class="mt-6 inline-flex items-center gap-2 font-semibold text-brand-yellow transition-all group-hover:gap-3">
                            Ajukan kelas private <x-icon name="arrow-right" class="size-5" />
                        </span>
                    </a>
                </li>
            </ul>
        </div>
    </section>

    {{-- KATEGORI --}}
    <section class="border-b border-ink-line">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 md:py-16">
            <h2 class="text-5xl leading-none sm:text-6xl">Pilih <span class="text-gradient">kategori</span></h2>
            <div class="mt-8 grid gap-5 md:grid-cols-2">
                @foreach ($categories as $category)
                    <a href="{{ $category['url'] }}" target="_blank" rel="noopener" class="group flex flex-col rounded-3xl bg-white/[0.03] p-6 ring-1 ring-ink-line transition duration-300 hover:-translate-y-1 hover:ring-brand-yellow/50 sm:p-7">
                        <div class="flex items-center justify-between gap-4">
                            <span class="flex items-center gap-3">
                                <span class="grid size-11 place-items-center rounded-xl bg-white/[0.06] text-brand-yellow ring-1 ring-white/10"><x-icon :name="$category['icon']" class="size-5" /></span>
                                <span class="font-display text-3xl leading-none text-white">{{ $category['label'] }}</span>
                            </span>
                            <span class="shrink-0 rounded-full bg-white/10 px-3 py-1 text-sm font-semibold text-white">{{ $category['count'] }} kelas</span>
                        </div>
                        <ul class="mt-5 flex flex-wrap gap-2" aria-label="Mata pelajaran {{ $category['label'] }}">
                            @foreach ($category['subjects'] as $subject)
                                <li class="rounded-full px-3 py-1 text-sm text-neutral-300 ring-1 ring-ink-line">{{ $subject }}</li>
                            @endforeach
                        </ul>
                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand-yellow transition-all group-hover:gap-3">
                            Lihat kelas {{ $category['label'] }} <x-icon name="arrow-right" class="size-4" />
                        </span>
                    </a>
                @endforeach
            </div>
            <p class="mt-6 text-sm text-neutral-400">Untuk jenjang: {{ implode(', ', $levels) }}.</p>
        </div>
    </section>

    {{-- KELAS UNGGULAN --}}
    @if (count($featured))
        <section class="border-b border-ink-line bg-ink-soft/40">
            <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 md:py-16">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <h2 class="text-5xl leading-none sm:text-6xl">Kelas <span class="text-gradient">unggulan</span></h2>
                    <a href="{{ $akademikUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-yellow transition-all hover:gap-2">
                        Semua kelas <x-icon name="arrow-right" class="size-4" />
                    </a>
                </div>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featured as $course)
                        <a href="{{ $course['url'] }}" target="_blank" rel="noopener" class="group flex flex-col rounded-3xl border border-ink-line bg-ink p-6 transition duration-300 hover:-translate-y-1 hover:border-brand-red/70 hover:shadow-[0_20px_50px_-25px_rgba(231,0,0,0.55)]">
                            <span class="text-xs font-semibold tracking-widest text-neutral-400 uppercase">{{ $course['category_label'] }} · {{ $course['level'] }}</span>
                            <span class="mt-2 font-display text-3xl leading-none text-white group-hover:text-brand-yellow">{{ $course['title'] }}</span>
                            <span class="mt-3 text-sm text-neutral-400">{{ $course['description'] }}</span>
                            <span class="mt-auto flex items-end justify-between gap-3 pt-5">
                                <span class="text-sm text-neutral-300">{{ $course['schedule_note'] }}</span>
                                <x-course-price :price="$course['price']" size="sm" class="shrink-0 text-right" />
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ALUR --}}
    <section class="border-b border-ink-line">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 md:py-16">
            <h2 class="text-5xl leading-none sm:text-6xl">Cara <span class="text-gradient">mulai</span></h2>
            <ol class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($process as $step)
                    <li class="rounded-3xl bg-white/[0.03] p-6 ring-1 ring-ink-line">
                        <span class="grid size-10 place-items-center rounded-full bg-gradient-to-br from-brand-red to-brand-yellow font-display text-xl text-ink">{{ $loop->iteration }}</span>
                        <h3 class="mt-4 font-sans text-lg font-semibold tracking-normal">{{ $step['title'] }}</h3>
                        <p class="mt-1 text-sm text-neutral-400">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- FAQ + AJAKAN --}}
    <section>
        <div class="mx-auto grid max-w-6xl items-start gap-10 px-4 py-14 sm:px-6 md:py-16 lg:grid-cols-[1.4fr_1fr]">
            @if (count($faqs))
                <div>
                    <h2 class="text-5xl leading-none sm:text-6xl">Sering <span class="text-gradient">ditanyakan</span></h2>
                    <div class="mt-8 divide-y divide-ink-line rounded-3xl ring-1 ring-ink-line">
                        @foreach ($faqs as $faq)
                            <details class="group px-6 py-5 [&_summary::-webkit-details-marker]:hidden" @if ($loop->first) open @endif>
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-white">
                                    {{ $faq['q'] }}
                                    <x-icon name="arrow-right" class="size-5 shrink-0 text-brand-yellow transition duration-300 group-open:rotate-90" />
                                </summary>
                                <p class="mt-3 text-neutral-300">{{ $faq['a'] }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="rounded-3xl bg-gradient-to-br from-brand-red to-brand-yellow p-px lg:sticky lg:top-24">
                <div class="rounded-[calc(1.5rem-1px)] bg-ink p-7">
                    <h2 class="text-4xl leading-none">Masih <span class="text-gradient">bingung?</span></h2>
                    <p class="mt-3 text-neutral-300">Ceritakan kebutuhan belajar siswa, nanti dibantu memilih kelas yang pas.</p>
                    <div class="mt-6 flex flex-col gap-3">
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary">
                            <x-icon name="whatsapp" class="size-5" /> Tanya lewat WhatsApp
                        </a>
                        <a href="{{ route('services.show', 'belajar-yuk') }}" class="btn-ghost">Tentang layanan Belajar Yuk!!</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
