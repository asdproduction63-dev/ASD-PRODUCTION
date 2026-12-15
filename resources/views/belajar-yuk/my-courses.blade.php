<x-layouts.participant title="Kelas Saya" current="courses">
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[28rem] rounded-full bg-brand-red/20 blur-3xl" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-6xl px-4 py-10 sm:px-6 md:py-14">
            <x-breadcrumb :items="[
                ['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')],
                ['label' => 'Kelas Saya'],
            ]" />
            <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-lg text-neutral-300">Halo, <strong class="font-semibold text-brand-yellow">{{ $participant['name'] }}</strong></p>
                    <h1 class="mt-1 text-6xl leading-none sm:text-7xl">Kelas <span class="text-gradient-flow">Saya</span></h1>
                </div>
                <p class="text-sm text-neutral-400">{{ $activeCount }} kelas aktif · {{ count($classes) }} total</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6">
        @if (count($classes))
            <ul class="grid gap-6 lg:grid-cols-2">
                @foreach ($classes as $class)
                    @php $active = $class['status'] === 'active'; @endphp
                    <li @class(['flex flex-col rounded-3xl p-6 sm:p-7', 'glass-panel relative' => $active, 'bg-white/[0.02] ring-1 ring-ink-line' => ! $active])>
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-xs font-semibold tracking-widest text-neutral-400 uppercase">{{ $class['category_label'] }} · {{ $class['level'] }}</span>
                            @if ($active)
                                <span class="rounded-full bg-emerald-400/15 px-2.5 py-0.5 text-xs font-bold text-emerald-300 ring-1 ring-emerald-400/40">Aktif</span>
                            @else
                                <span class="rounded-full bg-white/10 px-2.5 py-0.5 text-xs font-bold text-neutral-300 ring-1 ring-white/20">Akses berakhir</span>
                            @endif
                        </div>
                        <h2 @class(['mt-3 text-4xl leading-none', 'text-neutral-300' => ! $active])>{{ $class['title'] }}</h2>

                        <dl class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3 text-sm" data-no-reveal>
                            <div><dt class="text-neutral-400">Jadwal</dt><dd class="font-semibold text-white">{{ $class['schedule_note'] }}</dd></div>
                            <div><dt class="text-neutral-400">Materi</dt><dd class="font-semibold text-white">{{ $class['material_count'] }} materi</dd></div>
                            <div><dt class="text-neutral-400">Terdaftar</dt><dd class="font-semibold text-white">{{ $class['enrolled_label'] }}</dd></div>
                            <div><dt class="text-neutral-400">{{ $active ? 'Akses sampai' : 'Berakhir' }}</dt><dd class="font-semibold text-white">{{ $class['expired_label'] ?? 'Tanpa batas' }}</dd></div>
                        </dl>

                        <div class="mt-auto flex flex-col gap-3 pt-6 sm:flex-row">
                            @if ($active)
                                @if ($class['materials_url'])
                                    <a href="{{ $class['materials_url'] }}" class="btn-primary flex-1 px-4 text-sm">
                                        <x-icon name="book" class="size-4" /> Buka materi
                                    </a>
                                @endif
                                <a href="{{ $class['url'] }}" class="btn-ghost px-4 text-sm">Info kelas</a>
                            @else
                                <a href="{{ $class['renew_url'] }}" target="_blank" rel="noopener" class="btn-ghost flex-1 px-4 text-sm">
                                    <x-icon name="whatsapp" class="size-4" /> Perpanjang lewat WhatsApp
                                </a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <x-empty-state icon="book" title="Belum ada kelas">
                Kelas akan muncul di sini setelah pendaftaranmu dikonfirmasi admin.
                <x-slot:actions>
                    <a href="{{ route('courses.index') }}" class="btn-primary">Lihat kelas</a>
                </x-slot:actions>
            </x-empty-state>
        @endif
    </section>
</x-layouts.participant>
