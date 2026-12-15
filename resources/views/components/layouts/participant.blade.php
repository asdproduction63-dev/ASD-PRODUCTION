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
    $tab = 'inline-flex min-h-11 shrink-0 items-center gap-2 rounded-full px-4 text-sm font-semibold transition';
@endphp
<x-layouts.app :title="$title.' | Area Belajar | ASD Production'" :noindex="true" :floating-whatsapp="false">
    <div class="mx-auto max-w-6xl px-4 pt-6 sm:px-6" data-no-reveal>
        <div class="glass-panel flex flex-col gap-4 rounded-3xl p-4 sm:p-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex min-w-0 items-center gap-3">
                <span class="grid size-11 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-red to-brand-yellow font-display text-lg tracking-wide text-ink" aria-hidden="true">{{ \App\Support\MockParticipant::initials($participant['name']) }}</span>
                <div class="min-w-0">
                    <p class="text-xs font-semibold tracking-widest text-neutral-400 uppercase">Area belajar</p>
                    <p class="truncate font-semibold text-white">{{ $participant['name'] }}</p>
                    {{-- Status sesi: dari login peserta sungguhan; hilang setelah Keluar. --}}
                        <p class="mt-0.5 flex items-center gap-1.5 text-xs text-emerald-300" data-session-status="active">
                            <span class="size-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                            {{ ($sessionStatus['since'] ?? null) ? 'Masuk sejak '.$sessionStatus['since'] : 'Sedang masuk' }} · keluar otomatis setelah {{ config('session.lifetime') }} menit tidak aktif
                        </p>
                </div>
            </div>

            <nav aria-label="Area belajar" class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-1 lg:pb-0">
                <a href="{{ route('participant.courses') }}" @if ($current === 'courses') aria-current="page" @endif
                   @class([$tab, 'bg-white text-ink' => $current === 'courses', 'bg-white/[0.06] text-neutral-200 ring-1 ring-white/10 hover:bg-white/10' => $current !== 'courses'])>
                    <x-icon name="grid" class="size-4" /> Kelas Saya
                </a>
                @foreach ($activeClasses as $class)
                    <a href="{{ route('participant.materials', $class['slug']) }}" @if ($current === $class['slug']) aria-current="page" @endif
                       @class([$tab, 'bg-white text-ink' => $current === $class['slug'], 'bg-white/[0.06] text-neutral-200 ring-1 ring-white/10 hover:bg-white/10' => $current !== $class['slug']])>
                        <x-icon name="book" class="size-4" /> {{ $class['title'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-start gap-2">
                <a href="{{ $helpUrl }}" target="_blank" rel="noopener" class="btn-ghost min-h-11 px-4 text-sm">
                    <x-icon name="whatsapp" class="size-4" /> Bantuan
                </a>
                <x-participant-logout />
            </div>
        </div>
    </div>

    @if (session('participant_welcome'))
        <div class="mx-auto max-w-6xl px-4 pt-4 sm:px-6">
            <p class="flex gap-3 rounded-2xl bg-emerald-400/10 px-4 py-3 text-sm text-emerald-100 ring-1 ring-emerald-400/40" role="status">
                <x-icon name="check" class="mt-0.5 size-4 shrink-0 text-emerald-300" /> {{ session('participant_welcome') }}
            </p>
        </div>
    @endif

    {{ $slot }}
</x-layouts.app>
