<x-layouts.participant :title="$material['title']" :current="$course['slug']">
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 md:py-14">
        <x-breadcrumb :items="[
            ['label' => 'Kelas Saya', 'href' => route('participant.courses')],
            ['label' => $course['title'], 'href' => route('participant.materials', $course['slug'])],
            ['label' => 'Materi '.$position],
        ]" />

        <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <p class="text-xs font-semibold tracking-widest text-neutral-400 uppercase">Materi {{ $position }} dari {{ $total }} · {{ $material['file_type'] }}</p>
                <h1 class="mt-2 text-4xl leading-none sm:text-5xl">{{ $material['title'] }}</h1>
                @if ($material['description'])
                    <p class="mt-3 max-w-2xl text-neutral-300">{{ $material['description'] }}</p>
                @endif
            </div>
            @if ($downloadUrl && $fileAvailable)
                <a href="{{ $downloadUrl }}" rel="nofollow" class="btn-primary shrink-0 px-5 text-sm">
                    <x-icon name="arrow-down" class="size-4" /> Unduh {{ $material['file_type'] }}
                </a>
            @endif
        </div>

        <div class="mt-8 overflow-hidden rounded-3xl bg-black/50 ring-1 ring-ink-line" data-no-reveal>
            @if (! $fileAvailable)
                <x-empty-state icon="lock" title="File belum diunggah" class="m-4 border-white/15 sm:m-6">
                    Ini pratinjau dengan data tiruan, jadi belum ada file sungguhan. Setelah admin mengunggah materi, {{ $material['file_type'] === 'Video' ? 'videonya diputar' : 'dokumennya tampil' }} di sini.
                </x-empty-state>
            @elseif ($material['file_type'] === 'Video')
                {{-- Materi "hanya dibuka": tombol unduh bawaan pemutar disembunyikan. Ini mengurangi, bukan mencegah sepenuhnya, penyalinan. --}}
                <video controls preload="metadata" class="aspect-video w-full bg-black"
                       @unless ($material['is_downloadable']) controlslist="nodownload" oncontextmenu="return false" @endunless>
                    <source src="{{ $viewUrl }}" type="video/mp4">
                    Peramban ini belum bisa memutar video. Coba buka lewat peramban lain.
                </video>
            @else
                <iframe src="{{ $viewUrl }}" title="{{ $material['title'] }}" class="h-[75vh] min-h-[28rem] w-full bg-white" loading="lazy" referrerpolicy="no-referrer"></iframe>
            @endif
        </div>

        <p class="mt-4 flex items-start gap-2 text-sm text-neutral-400">
            <x-icon name="lock" class="mt-0.5 size-4 shrink-0 text-brand-yellow" />
            Khusus peserta kelas. Tautan file berlaku {{ $linkMinutes }} menit; muat ulang halaman ini bila sudah kedaluwarsa.
        </p>

        <nav aria-label="Materi lain" class="mt-10 grid gap-3 sm:grid-cols-2">
            @if ($previous)
                <a href="{{ $previous['url'] }}" rel="prev" class="group rounded-2xl bg-white/[0.03] p-4 ring-1 ring-ink-line transition hover:ring-brand-yellow/60">
                    <span class="flex items-center gap-1 text-xs text-neutral-400"><x-icon name="chevron-left" class="size-3.5" /> Sebelumnya</span>
                    <span class="mt-1 block font-semibold text-white group-hover:text-brand-yellow">{{ $previous['title'] }}</span>
                </a>
            @else
                <span class="hidden sm:block"></span>
            @endif
            @if ($next)
                <a href="{{ $next['url'] }}" rel="next" class="group rounded-2xl bg-white/[0.03] p-4 text-right ring-1 ring-ink-line transition hover:ring-brand-yellow/60">
                    <span class="text-xs text-neutral-400">Berikutnya →</span>
                    <span class="mt-1 block font-semibold text-white group-hover:text-brand-yellow">{{ $next['title'] }}</span>
                </a>
            @else
                <a href="{{ route('participant.materials', $course['slug']) }}" class="rounded-2xl bg-white/[0.03] p-4 text-right ring-1 ring-ink-line transition hover:ring-brand-yellow/60">
                    <span class="text-xs text-neutral-400">Materi terakhir</span>
                    <span class="mt-1 block font-semibold text-white">Kembali ke daftar materi</span>
                </a>
            @endif
        </nav>
    </section>
</x-layouts.participant>
