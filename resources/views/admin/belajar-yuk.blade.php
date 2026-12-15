<x-layouts.admin title="Tinjauan Belajar Yuk!!">
    @php
        $tones = [
            'yellow' => 'bg-brand-yellow/15 text-brand-yellow ring-brand-yellow/40',
            'blue' => 'bg-sky-400/15 text-sky-300 ring-sky-400/40',
            'green' => 'bg-emerald-400/15 text-emerald-300 ring-emerald-400/40',
            'gray' => 'bg-white/10 text-neutral-300 ring-white/20',
        ];
        $tabs = [
            'registrations' => ['label' => 'Pendaftaran kelas', 'icon' => 'book', 'rows' => $registrations, 'statuses' => $registrationStatuses],
            'requests' => ['label' => 'Pengajuan private', 'icon' => 'home', 'rows' => $requests, 'statuses' => $privateStatuses],
        ];
        $newCount = fn ($rows) => count(array_filter($rows, fn ($r) => $r['status'] === 'new'));
    @endphp

    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">Belajar Yuk!!</p>
            <h1 class="mt-1 text-5xl leading-none">Tinjauan <span class="text-gradient">masuk</span></h1>
        </div>
        <p class="text-sm text-neutral-400">Tindak lanjuti lewat WhatsApp, lalu perbarui statusnya.</p>
    </div>

    {{-- Ringkasan --}}
    <dl class="mt-8 grid gap-4 sm:grid-cols-3">
        @foreach ([
            ['Pendaftaran baru', $newCount($registrations), 'book'],
            ['Pengajuan private baru', $newCount($requests), 'home'],
            ['Kelas private terjadwal', count(array_filter($requests, fn ($r) => $r['status'] === 'scheduled')), 'check'],
        ] as [$label, $value, $icon])
            <div class="glass-panel relative rounded-3xl p-5">
                <dt class="flex items-center gap-2 text-sm text-neutral-300"><x-icon :name="$icon" class="size-4 text-brand-yellow" /> {{ $label }}</dt>
                <dd class="mt-2 font-display text-5xl leading-none text-white">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="mt-10" x-data="{ tab: 'registrations', status: 'all', q: '', open: null, changed: {} }">
        {{-- Tab --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="grid grid-cols-2 gap-2 sm:flex" role="tablist" aria-label="Jenis tinjauan">
                @foreach ($tabs as $key => $tab)
                    <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}"
                            :aria-selected="tab === @js($key) ? 'true' : 'false'"
                            @click="tab = @js($key); status = 'all'; open = null"
                            :class="{ 'glass-pill text-white': tab === @js($key), 'text-neutral-300 ring-1 ring-ink-line hover:text-white': tab !== @js($key) }"
                            class="inline-flex min-h-11 flex-wrap items-center justify-center gap-x-2 gap-y-1 rounded-3xl px-3 py-2 text-sm font-semibold transition sm:rounded-full sm:px-4">
                        <span class="inline-flex items-center gap-2"><x-icon :name="$tab['icon']" class="size-4 shrink-0" /> {{ $tab['label'] }}</span>
                        <span class="rounded-full bg-brand-red px-2 py-0.5 text-xs font-bold whitespace-nowrap text-white">{{ $newCount($tab['rows']) }} baru</span>
                    </button>
                @endforeach
            </div>
            <label class="relative block lg:w-72">
                <span class="sr-only">Cari nama</span>
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-neutral-400" />
                <input type="search" x-model="q" placeholder="Cari nama siswa atau pemohon"
                       class="h-11 w-full rounded-full bg-white/[0.04] pr-4 pl-10 text-sm text-white ring-1 ring-ink-line outline-none placeholder:text-neutral-500 focus:ring-2 focus:ring-brand-yellow">
            </label>
        </div>

        @foreach ($tabs as $key => $tab)
            <section id="panel-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}" x-show="tab === @js($key)" @if ($key !== 'registrations') style="display: none" @endif class="mt-6">
                {{-- Filter status --}}
                <div class="flex flex-wrap gap-2" role="group" aria-label="Saring status">
                    @foreach (['all' => ['label' => 'Semua']] + $tab['statuses'] as $value => $meta)
                        <button type="button" @click="status = @js($value)" :aria-pressed="status === @js($value) ? 'true' : 'false'"
                                :class="{ 'bg-white/10 text-white ring-brand-yellow/70': status === @js($value), 'text-neutral-400 ring-ink-line hover:text-white': status !== @js($value) }"
                                class="inline-flex min-h-9 items-center rounded-full px-3 text-xs font-semibold ring-1 transition">
                            {{ $meta['label'] }}
                        </button>
                    @endforeach
                </div>

                <ul class="mt-4 space-y-3">
                    @foreach ($tab['rows'] as $row)
                        @php
                            $id = $row['id'];
                            $search = mb_strtolower($row['student'].' '.($row['guardian'] ?? $row['requester'] ?? ''));
                            $what = $key === 'registrations' ? $row['course'] : $row['subject'].' · '.$row['region'];
                        @endphp
                        <li x-show="(status === 'all' || (changed[{{ $id }}] ?? @js($row['status'])) === status) && (! q || @js($search).includes(q.toLowerCase()))"
                            class="overflow-hidden rounded-2xl bg-white/[0.03] ring-1 ring-ink-line">
                            <button type="button" @click="open = open === {{ $id }} ? null : {{ $id }}" :aria-expanded="open === {{ $id }} ? 'true' : 'false'"
                                    aria-controls="row-{{ $id }}"
                                    class="flex w-full flex-col gap-2 p-4 text-left transition hover:bg-white/[0.03] sm:flex-row sm:items-center sm:gap-4">
                                <span class="min-w-0 flex-1">
                                    <span class="block font-semibold text-white">{{ $row['student'] }} <span class="font-normal text-neutral-400">· {{ $row['level'] }}</span></span>
                                    <span class="block truncate text-sm text-neutral-400">{{ $what }}</span>
                                </span>
                                <span class="text-xs text-neutral-400">{{ \Illuminate\Support\Carbon::parse($row['at'])->locale('id')->translatedFormat('d M Y, H.i') }}</span>
                                {{-- Lencana status mengikuti perubahan status (tiruan) di browser --}}
                                @foreach ($tab['statuses'] as $value => $meta)
                                    <span x-show="(changed[{{ $id }}] ?? @js($row['status'])) === @js($value)"
                                          @if ($row['status'] !== $value) style="display: none" @endif
                                          class="inline-flex w-fit items-center rounded-full px-2.5 py-0.5 text-xs font-bold ring-1 {{ $tones[$meta['tone']] }}">{{ $meta['label'] }}</span>
                                @endforeach
                            </button>

                            <div id="row-{{ $id }}" x-show="open === {{ $id }}" style="display: none" class="border-t border-ink-line p-4 sm:p-5">
                                <dl class="grid gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                                    @if ($key === 'registrations')
                                        <div><dt class="text-neutral-400">Kelas</dt><dd class="font-semibold text-white">{{ $row['course'] }}</dd></div>
                                        <div><dt class="text-neutral-400">Orang tua/wali</dt><dd class="font-semibold text-white">{{ $row['guardian'] ?? '–' }}</dd></div>
                                        <div><dt class="text-neutral-400">Email</dt><dd class="font-semibold break-all text-white">{{ $row['email'] }}</dd></div>
                                    @else
                                        <div><dt class="text-neutral-400">Pemohon</dt><dd class="font-semibold text-white">{{ $row['requester'] }}</dd></div>
                                        <div><dt class="text-neutral-400">Mata pelajaran</dt><dd class="font-semibold text-white">{{ $row['subject'] }}</dd></div>
                                        <div><dt class="text-neutral-400">Wilayah</dt><dd class="font-semibold text-white">{{ $row['region'] }}</dd></div>
                                        <div><dt class="text-neutral-400">Alamat</dt><dd class="font-semibold text-white">{{ $row['address'] }}</dd></div>
                                        <div><dt class="text-neutral-400">Preferensi jadwal</dt><dd class="font-semibold text-white">{{ $row['schedule'] }}</dd></div>
                                    @endif
                                    <div><dt class="text-neutral-400">No. WhatsApp</dt><dd class="font-semibold text-white">{{ $row['phone'] }}</dd></div>
                                    @if ($row['notes'])
                                        <div class="sm:col-span-2"><dt class="text-neutral-400">Catatan</dt><dd class="text-neutral-200">{{ $row['notes'] }}</dd></div>
                                    @endif
                                </dl>
                                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center">
                                    <a href="{{ $row['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary px-5 py-2.5 text-sm">
                                        <x-icon name="whatsapp" class="size-4" /> Hubungi lewat WhatsApp
                                    </a>
                                    <label class="flex items-center gap-2 text-sm text-neutral-300">
                                        Ubah status
                                        <select @change="changed[{{ $id }}] = $event.target.value"
                                                class="h-10 rounded-full bg-white/[0.06] pr-8 pl-4 text-sm font-semibold text-white ring-1 ring-ink-line outline-none focus:ring-2 focus:ring-brand-yellow">
                                            @foreach ($tab['statuses'] as $value => $meta)
                                                <option value="{{ $value }}" class="bg-ink" @selected($row['status'] === $value)>{{ $meta['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                    <span x-show="changed[{{ $id }}]" style="display: none" class="text-xs text-brand-yellow">Belum tersimpan (data tiruan)</span>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</x-layouts.admin>
