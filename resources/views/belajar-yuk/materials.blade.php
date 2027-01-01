<x-layouts.participant :title="'Materi '.$course['title']" :current="$course['slug']">
    <section class="bg-white pt-8 pb-20 text-asd-ink">
        <div class="asd-container">
            <x-breadcrumb light :items="[
                ['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')],
                ['label' => 'Kelas Saya', 'href' => route('participant.courses')],
                ['label' => 'Materi'],
            ]" />
            <p class="mt-8 text-lg text-asd-muted">{{ $course['category_label'] }} · {{ $course['level'] }}</p>
            <h1 class="asd-heading-section mt-1">Materi {{ $course['title'] }}</h1>

            <dl class="mt-8 flex flex-wrap gap-x-12 gap-y-4 text-base">
                <div><dt class="text-asd-muted">Jadwal</dt><dd class="font-semibold">{{ $course['schedule_note'] }}</dd></div>
                <div><dt class="text-asd-muted">Materi</dt><dd class="font-semibold">{{ count($materials) }} materi</dd></div>
                <div><dt class="text-asd-muted">Akses sampai</dt><dd class="font-semibold">{{ $expiredLabel ?? 'Tanpa batas' }}</dd></div>
            </dl>

            <p class="mt-8 flex max-w-[50em] items-start gap-3 rounded-[4px] bg-asd-mist p-5 text-base leading-[1.6]">
                <x-icon name="lock" class="mt-1 size-4 shrink-0 text-asd-red" />
                <span>Materi ini khusus peserta kelas. Tautan file berlaku {{ $linkMinutes }} menit dan hanya bisa dibuka selama akses Anda aktif. Mohon tidak membagikan file ke orang lain.</span>
            </p>

            @if (count($materials))
                <ol class="mt-10 border-b border-asd-line-strong">
                    @foreach ($materials as $material)
                        <li class="flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-asd-line-strong py-5">
                            <span class="w-14 shrink-0 text-base font-semibold text-asd-red-dark">{{ $material['file_type'] }}</span>
                            <span class="flex-[1_1_240px]">
                                <span class="block text-lg font-semibold">{{ $material['title'] }}</span>
                                @if ($material['description'])
                                    <span class="mt-0.5 block text-base text-asd-muted">{{ $material['description'] }}</span>
                                @endif
                            </span>
                            <span class="text-base text-asd-muted">{{ $material['is_downloadable'] ? 'Bisa diunduh' : 'Hanya dibuka' }}</span>
                            <a href="{{ $material['url'] }}" class="btn-outline min-h-11 px-6 py-2">
                                Buka <span class="sr-only">{{ $material['title'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            @else
                <x-empty-state icon="book" title="Materi belum tersedia" class="mt-10">
                    Admin belum mengunggah materi untuk kelas ini.
                </x-empty-state>
            @endif

            <a href="{{ route('participant.courses') }}" class="mt-8 inline-flex min-h-11 items-center gap-2 text-base font-semibold text-asd-red-dark underline-offset-4 hover:underline">
                <x-icon name="chevron-left" class="size-4" /> Kembali ke Kelas Saya
            </a>
        </div>
    </section>
</x-layouts.participant>
