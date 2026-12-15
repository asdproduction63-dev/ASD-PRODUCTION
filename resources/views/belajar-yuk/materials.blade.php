<x-layouts.participant :title="'Materi '.$course['title']" :current="$course['slug']">
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 md:py-14">
        <x-breadcrumb :items="[
            ['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')],
            ['label' => 'Kelas Saya', 'href' => route('participant.courses')],
            ['label' => 'Materi'],
        ]" />
        <p class="mt-6 text-xs font-semibold tracking-widest text-neutral-400 uppercase">{{ $course['category_label'] }} · {{ $course['level'] }}</p>
        <h1 class="mt-2 text-5xl leading-none sm:text-6xl">Materi <span class="text-gradient-flow">{{ $course['title'] }}</span></h1>

        <dl class="mt-6 grid grid-cols-2 gap-3 text-sm sm:grid-cols-3" data-no-reveal>
            <div class="rounded-2xl bg-white/[0.03] px-4 py-3 ring-1 ring-ink-line"><dt class="text-neutral-400">Jadwal</dt><dd class="font-semibold text-white">{{ $course['schedule_note'] }}</dd></div>
            <div class="rounded-2xl bg-white/[0.03] px-4 py-3 ring-1 ring-ink-line"><dt class="text-neutral-400">Materi</dt><dd class="font-semibold text-white">{{ count($materials) }} materi</dd></div>
            <div class="col-span-2 rounded-2xl bg-white/[0.03] px-4 py-3 ring-1 ring-ink-line sm:col-span-1"><dt class="text-neutral-400">Akses sampai</dt><dd class="font-semibold text-white">{{ $expiredLabel ?? 'Tanpa batas' }}</dd></div>
        </dl>

        <p class="mt-4 flex items-start gap-3 rounded-2xl bg-white/[0.04] p-4 text-sm text-neutral-300 ring-1 ring-white/10">
            <x-icon name="lock" class="mt-0.5 size-4 shrink-0 text-brand-yellow" />
            <span>Materi ini khusus peserta kelas. Tautan file berlaku {{ $linkMinutes }} menit dan hanya bisa dibuka selama aksesmu aktif. Mohon tidak membagikan file ke orang lain.</span>
        </p>

        @if (count($materials))
            <ol class="mt-8 space-y-3">
                @foreach ($materials as $material)
                    <li class="flex flex-col gap-4 rounded-2xl bg-white/[0.03] p-4 ring-1 ring-ink-line sm:flex-row sm:items-center">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-white/[0.06] text-xs font-bold text-brand-yellow">{{ $material['file_type'] }}</span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-semibold text-white">{{ $material['title'] }}</span>
                            @if ($material['description'])
                                <span class="mt-0.5 block text-sm text-neutral-400">{{ $material['description'] }}</span>
                            @endif
                        </span>
                        <span class="shrink-0 text-xs text-neutral-400">{{ $material['is_downloadable'] ? 'Bisa diunduh' : 'Hanya dibuka' }}</span>
                        <a href="{{ $material['url'] }}" class="btn-ghost shrink-0 px-4 text-sm">
                            Buka <span class="sr-only">{{ $material['title'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ol>
        @else
            <x-empty-state icon="book" title="Materi belum tersedia" class="mt-8">
                Admin belum mengunggah materi untuk kelas ini.
            </x-empty-state>
        @endif

        <a href="{{ route('participant.courses') }}" class="mt-10 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-neutral-300 hover:text-brand-yellow">
            <x-icon name="chevron-left" class="size-4" /> Kembali ke Kelas Saya
        </a>
    </section>
</x-layouts.participant>
