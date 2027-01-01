@props(['title', 'current' => null])
{{--
    Layout area belajar peserta (semua halamannya di balik middleware auth + student).
    $current: 'courses' untuk Kelas Saya, atau slug kelas untuk halaman materinya.
--}}
@php
    $sessionStatus = \App\Support\ParticipantSession::status();
    $participant = ['name' => $sessionStatus['name'] ?? (auth()->user()?->name ?? 'Peserta')];
    $activeClasses = auth()->check() ? \App\Support\ParticipantCourses::activeFor(auth()->user()) : [];
    $helpUrl = \App\Support\MockData::whatsappUrl(\App\Support\MockData::WHATSAPP, 'Halo Kak Alif, saya peserta Belajar Yuk!! dan butuh bantuan di area belajar.');
    $tab = 'inline-flex min-h-11 items-center gap-2 border-b-[3px] text-base font-semibold';
    $tabOn = 'border-asd-red text-asd-ink';
    $tabOff = 'border-transparent text-asd-muted hover:border-asd-field hover:text-asd-ink';
@endphp
<x-layouts.app :title="$title.' | Area Belajar | ASD Production'" :noindex="true" :floating-whatsapp="false">
    <div class="border-b border-asd-line bg-asd-mist text-asd-ink" data-no-reveal>
        <div class="asd-container pt-5">
            <div class="flex flex-wrap items-center justify-between gap-x-8 gap-y-4">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="grid size-12 shrink-0 place-items-center rounded-[2px] bg-asd-yellow text-lg font-semibold" aria-hidden="true">{{ \App\Support\MockParticipant::initials($participant['name']) }}</span>
                    <div class="min-w-0">
                        <p class="text-lg font-semibold">{{ $participant['name'] }}</p>
                        {{-- Status sesi: dari login peserta sungguhan; hilang setelah Keluar. --}}
                        <p class="text-[15px] leading-snug text-asd-muted" data-session-status="active">
                            {{ ($sessionStatus['since'] ?? null) ? 'Masuk sejak '.$sessionStatus['since'] : 'Sedang masuk' }} · keluar otomatis setelah {{ config('session.lifetime') }} menit tidak aktif
                        </p>
                    </div>
                </div>
                <div class="flex items-start gap-2">
                    <a href="{{ $helpUrl }}" target="_blank" rel="noopener" class="btn-outline min-h-11 px-4 py-2 text-base">
                        <x-icon name="whatsapp" class="size-4" /> Bantuan
                    </a>
                    <x-participant-logout />
                </div>
            </div>
            <nav aria-label="Area belajar" class="mt-3 flex flex-wrap gap-x-7">
                <a href="{{ route('participant.courses') }}" @if ($current === 'courses') aria-current="page" @endif
                   class="{{ $tab }} {{ $current === 'courses' ? $tabOn : $tabOff }}">
                    <x-icon name="grid" class="size-4" /> Kelas Saya
                </a>
                @foreach ($activeClasses as $class)
                    <a href="{{ route('participant.materials', $class['slug']) }}" @if ($current === $class['slug']) aria-current="page" @endif
                       class="{{ $tab }} {{ $current === $class['slug'] ? $tabOn : $tabOff }}">
                        <x-icon name="book" class="size-4" /> {{ $class['title'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    @if (session('participant_welcome'))
        <div class="asd-container pt-6">
            <x-status-note>{{ session('participant_welcome') }}</x-status-note>
        </div>
    @endif

    {{ $slot }}
</x-layouts.app>
