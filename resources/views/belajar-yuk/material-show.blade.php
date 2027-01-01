<x-layouts.participant :title="$material['title']" :current="$course['slug']">
    @php($step = 'group rounded-[4px] border border-asd-line-strong p-5 hover:border-asd-ink')
    <section class="bg-white pt-8 pb-20 text-asd-ink">
        <div class="asd-container">
            <x-breadcrumb light :items="[
                ['label' => 'Kelas Saya', 'href' => route('participant.courses')],
                ['label' => $course['title'], 'href' => route('participant.materials', $course['slug'])],
                ['label' => 'Materi '.$position],
            ]" />

            <div class="mt-8 flex flex-wrap items-end justify-between gap-x-10 gap-y-5">
                <div class="min-w-0">
                    <p class="text-lg text-asd-muted">Materi {{ $position }} dari {{ $total }} · {{ $material['file_type'] }}</p>
                    <h1 class="asd-heading-section mt-1">{{ $material['title'] }}</h1>
                    @if ($material['description'])
                        <p class="mt-3 max-w-[38em] text-lg leading-[1.6] text-asd-muted">{{ $material['description'] }}</p>
                    @endif
                </div>
                @if ($downloadUrl && $fileAvailable)
                    <a href="{{ $downloadUrl }}" rel="nofollow" class="btn-primary shrink-0">
                        <x-icon name="arrow-down" class="size-5" /> Unduh {{ $material['file_type'] }}
                    </a>
                @endif
            </div>

            <div class="mt-8 overflow-hidden rounded-[4px] border border-asd-line bg-asd-mist" data-no-reveal>
                @if (! $fileAvailable)
                    <x-empty-state icon="lock" title="File belum diunggah">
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

            <p class="mt-4 flex items-start gap-2 text-base text-asd-muted">
                <x-icon name="lock" class="mt-1 size-4 shrink-0 text-asd-red" />
                <span>Khusus peserta kelas. Tautan file berlaku {{ $linkMinutes }} menit; muat ulang halaman ini bila sudah kedaluwarsa.</span>
            </p>

            <nav aria-label="Materi lain" class="mt-10 grid gap-4 sm:grid-cols-2">
                @if ($previous)
                    <a href="{{ $previous['url'] }}" rel="prev" class="{{ $step }}">
                        <span class="flex items-center gap-1 text-base text-asd-muted"><x-icon name="chevron-left" class="size-4" /> Sebelumnya</span>
                        <span class="mt-1 block text-lg font-semibold group-hover:text-asd-red-dark">{{ $previous['title'] }}</span>
                    </a>
                @else
                    <span class="hidden sm:block"></span>
                @endif
                @if ($next)
                    <a href="{{ $next['url'] }}" rel="next" class="{{ $step }} text-right">
                        <span class="text-base text-asd-muted">Berikutnya →</span>
                        <span class="mt-1 block text-lg font-semibold group-hover:text-asd-red-dark">{{ $next['title'] }}</span>
                    </a>
                @else
                    <a href="{{ route('participant.materials', $course['slug']) }}" class="{{ $step }} text-right">
                        <span class="text-base text-asd-muted">Materi terakhir</span>
                        <span class="mt-1 block text-lg font-semibold group-hover:text-asd-red-dark">Kembali ke daftar materi</span>
                    </a>
                @endif
            </nav>
        </div>
    </section>
</x-layouts.participant>
