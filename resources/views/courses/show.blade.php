<x-layouts.app
    :title="$course['title'].' | Kelas Belajar Yuk!! | ASD Production'"
    :description="$course['description']">

    {{-- JUDUL & INFO SINGKAT --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[28rem] rounded-full bg-brand-red/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-40 -left-32 size-[24rem] rounded-full bg-brand-yellow/10 blur-3xl" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-brand-red to-brand-yellow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-6xl px-4 py-14 sm:px-6 md:py-20">
            <x-breadcrumb :items="[
                ['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')],
                ['label' => 'Kelas Online', 'href' => route('courses.index')],
                ['label' => $course['title']],
            ]" />

            <div class="mt-6 flex flex-wrap items-center gap-2">
                <a href="{{ $categoryUrl }}" @class([
                    'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold transition hover:brightness-125',
                    'bg-brand-red/15 text-brand-red ring-1 ring-brand-red/30' => $course['category'] === 'agama_quran',
                    'bg-brand-yellow/10 text-brand-yellow ring-1 ring-brand-yellow/30' => $course['category'] === 'akademik',
                ])>
                    <x-icon :name="$course['category_icon']" class="size-3.5" /> {{ $course['category_label'] }}
                </a>
                <span class="rounded-full px-3 py-1 text-xs font-semibold tracking-widest text-neutral-300 uppercase ring-1 ring-ink-line">{{ $course['subject'] }}</span>
            </div>
            <h1 class="mt-4 max-w-4xl text-5xl leading-none sm:text-7xl">{{ $course['title'] }}</h1>
            <p class="mt-5 max-w-2xl text-lg text-neutral-300">{{ $course['description'] }}</p>
        </div>
    </section>

    {{-- ISI & PENDAFTARAN --}}
    <section class="mx-auto grid max-w-6xl items-start gap-10 px-4 py-12 sm:px-6 lg:grid-cols-[1.4fr_1fr] lg:gap-14">
        <div>
            <h2 class="text-4xl leading-none">Yang <span class="text-gradient">dipelajari</span></h2>
            <ol class="mt-6 space-y-3">
                @foreach ($course['topics'] as $topic)
                    <li class="flex items-center gap-4 rounded-2xl bg-white/[0.03] p-4 ring-1 ring-ink-line">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-red to-brand-yellow font-display text-lg text-ink">{{ $loop->iteration }}</span>
                        <span class="font-semibold text-white">{{ $topic }}</span>
                    </li>
                @endforeach
            </ol>

            {{-- FORMULIR PENDAFTARAN --}}
            <div id="daftar" class="mt-12 scroll-mt-24">
                <h2 class="text-4xl leading-none">Daftar <span class="text-gradient">kelas ini</span></h2>
                <ol class="mt-4 grid gap-2 text-sm text-neutral-300 sm:grid-cols-2" data-no-reveal>
                    <li class="flex gap-2"><span class="font-display text-lg leading-none text-brand-yellow">1</span> Isi data peserta di bawah.</li>
                    <li class="flex gap-2"><span class="font-display text-lg leading-none text-brand-yellow">2</span> Kirim lewat WhatsApp atau email.</li>
                    <li class="flex gap-2"><span class="font-display text-lg leading-none text-brand-yellow">3</span> Admin mengonfirmasi jadwal dan pembayaran.</li>
                    <li class="flex gap-2"><span class="font-display text-lg leading-none text-brand-yellow">4</span> Terima akun, lalu <a href="{{ route('participant.login') }}" class="font-semibold text-brand-yellow hover:underline">masuk area belajar</a>.</li>
                </ol>
                <x-course-registration-form class="mt-6" :course="$course" :levels="$levels" />
            </div>
        </div>

        {{-- Kartu info & daftar (menempel saat digulir di desktop) --}}
        {{-- Di HP tampil paling atas, supaya harga & tombol daftar langsung terlihat --}}
        <aside class="max-lg:order-first lg:sticky lg:top-24" aria-label="Info kelas">
            <div class="glass-panel relative rounded-3xl p-6 sm:p-7">
                <x-course-price :price="$course['price']" size="lg" caption class="block" />

                <dl class="mt-6 space-y-4 border-t border-white/10 pt-5 text-sm">
                    @foreach ([
                        ['Jenjang', $course['level']],
                        ['Jadwal', $course['schedule_note']],
                        ['Durasi sesi', $course['session_duration_minutes'].' menit'],
                        ['Mata pelajaran', $course['subject']],
                    ] as [$label, $value])
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-neutral-400">{{ $label }}</dt>
                            <dd class="text-right font-semibold text-white">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div class="mt-6 flex flex-col gap-3">
                    <a href="#daftar" class="btn-primary">
                        <x-icon name="arrow-right" class="size-5" /> Daftar kelas ini
                    </a>
                    <a href="{{ $askUrl }}" target="_blank" rel="noopener" class="btn-ghost">
                        <x-icon name="chat" class="size-5" /> Tanya dulu
                    </a>
                    <a href="{{ $course['whatsapp_url'] }}" target="_blank" rel="noopener" class="text-center text-xs font-semibold text-neutral-400 underline-offset-4 hover:text-brand-yellow hover:underline">
                        Atau langsung daftar lewat WhatsApp
                    </a>
                </div>
            </div>
            <a href="{{ $privateUrl }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand-yellow transition-all hover:gap-3">
                <x-icon name="home" class="size-4" /> Mau guru datang ke rumah? Kelas private <x-icon name="arrow-right" class="size-4" />
            </a>
        </aside>
    </section>

    {{-- KELAS LAIN --}}
    @if (count($related))
        <section class="border-t border-ink-line">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <h2 class="text-4xl sm:text-5xl">Kelas <span class="text-gradient">lainnya</span></h2>
                    <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-brand-yellow hover:underline">Semua kelas →</a>
                </div>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <a href="{{ $item['url'] }}" class="group flex flex-col rounded-3xl border border-ink-line bg-ink-soft p-6 transition duration-300 hover:-translate-y-1 hover:border-brand-red/70 hover:shadow-[0_20px_50px_-25px_rgba(231,0,0,0.55)]">
                            <span class="text-xs font-semibold tracking-widest text-neutral-400 uppercase">{{ $item['category_label'] }} · {{ $item['level'] }}</span>
                            <span class="mt-2 font-display text-3xl leading-none text-white group-hover:text-brand-yellow">{{ $item['title'] }}</span>
                            <span class="mt-3 text-sm text-neutral-400">{{ $item['schedule_note'] }}</span>
                            <x-course-price :price="$item['price']" size="sm" class="mt-auto pt-5" />
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
