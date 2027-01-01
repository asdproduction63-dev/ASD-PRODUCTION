<x-layouts.admin title="Tinjauan Belajar Yuk!!">
    @php
        $tones = [
            'yellow' => 'bg-asd-yellow text-asd-ink ring-transparent',
            'blue' => 'bg-[#e6f0fb] text-[#0b4a8f] ring-[#0b4a8f]/40',
            'green' => 'bg-[#eef7f1] text-[#14532d] ring-[#1d6b3c]/40',
            'gray' => 'bg-asd-mist text-asd-muted ring-asd-field',
        ];
        $tabs = [
            'registrations' => ['label' => 'Pendaftaran kelas', 'icon' => 'book', 'rows' => $registrations, 'statuses' => $registrationStatuses],
            'requests' => ['label' => 'Pengajuan private', 'icon' => 'home', 'rows' => $requests, 'statuses' => $privateStatuses],
        ];
        $newCount = fn ($rows) => count(array_filter($rows, fn ($r) => $r['status'] === 'new'));
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-2">
        <div>
            <p class="text-lg text-asd-muted">Belajar Yuk!!</p>
            <h1 class="asd-heading-section mt-1">Tinjauan masuk</h1>
        </div>
        <p class="text-base text-asd-muted">Tindak lanjuti lewat WhatsApp, lalu perbarui statusnya.</p>
    </div>

    {{-- Ringkasan --}}
    <dl class="mt-8 grid gap-4 sm:grid-cols-3">
        @foreach ([
            ['Pendaftaran baru', $newCount($registrations), 'book'],
            ['Pengajuan private baru', $newCount($requests), 'home'],
            ['Kelas private terjadwal', count(array_filter($requests, fn ($r) => $r['status'] === 'scheduled')), 'check'],
        ] as [$label, $value, $icon])
            <div class="rounded-[4px] bg-asd-mist p-5">
                <dt class="flex items-center gap-2 text-base text-asd-muted"><x-icon :name="$icon" class="size-4 text-asd-red" /> {{ $label }}</dt>
                <dd class="mt-2 text-[44px] leading-none font-semibold tracking-[-0.03em]">{{ $value }}</dd>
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
                            :class="{ 'bg-asd-ink text-white border-asd-ink': tab === @js($key), 'bg-white border-asd-field hover:border-asd-ink': tab !== @js($key) }"
                            class="inline-flex min-h-11 flex-wrap items-center justify-center gap-x-2 gap-y-1 rounded-[2px] border px-3 py-2 text-base font-semibold sm:px-4">
                        <span class="inline-flex items-center gap-2"><x-icon :name="$tab['icon']" class="size-4 shrink-0" /> {{ $tab['label'] }}</span>
                        <span class="rounded-[2px] bg-asd-red px-2 py-0.5 text-sm font-semibold whitespace-nowrap text-white">{{ $newCount($tab['rows']) }} baru</span>
                    </button>
                @endforeach
            </div>
            <label class="relative block lg:w-72">
                <span class="sr-only">Cari nama</span>
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-asd-muted" />
                <input type="search" x-model="q" placeholder="Cari nama siswa atau pemohon"
                       class="asd-field min-h-11 py-2 pl-10 text-base">
            </label>
        </div>

        @foreach ($tabs as $key => $tab)
            <section id="panel-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}" x-show="tab === @js($key)" @if ($key !== 'registrations') style="display: none" @endif class="mt-6">
                {{-- Filter status --}}
                <div class="flex flex-wrap gap-2" role="group" aria-label="Saring status">
                    @foreach (['all' => ['label' => 'Semua']] + $tab['statuses'] as $value => $meta)
                        <button type="button" @click="status = @js($value)" :aria-pressed="status === @js($value) ? 'true' : 'false'"
                                :class="{ 'bg-asd-ink text-white border-asd-ink': status === @js($value), 'bg-white border-asd-field hover:border-asd-ink': status !== @js($value) }"
                                class="inline-flex min-h-11 items-center rounded-[2px] border px-3.5 text-base font-medium">
                            {{ $meta['label'] }}
                        </button>
                    @endforeach
                </div>

                <ul class="mt-6 space-y-3">
                    @foreach ($tab['rows'] as $row)
                        @php
                            $id = $row['id'];
                            $search = mb_strtolower($row['student'].' '.($row['guardian'] ?? $row['requester'] ?? ''));
                            $what = $key === 'registrations' ? $row['course'] : $row['subject'].' · '.$row['region'];
                        @endphp
                        <li x-show="(status === 'all' || (changed[{{ $id }}] ?? @js($row['status'])) === status) && (! q || @js($search).includes(q.toLowerCase()))"
                            class="overflow-hidden rounded-[4px] border border-asd-line-strong">
                            <button type="button" @click="open = open === {{ $id }} ? null : {{ $id }}" :aria-expanded="open === {{ $id }} ? 'true' : 'false'"
                                    aria-controls="row-{{ $id }}"
                                    class="flex w-full flex-col gap-2 p-4 text-left -outline-offset-3 hover:bg-asd-mist sm:flex-row sm:items-center sm:gap-4">
                                <span class="min-w-0 flex-1">
                                    <span class="block text-lg font-semibold">{{ $row['student'] }} <span class="font-normal text-asd-muted">· {{ $row['level'] }}</span></span>
                                    <span class="block text-base text-asd-muted">{{ $what }}</span>
                                </span>
                                <span class="text-base text-asd-muted">{{ \Illuminate\Support\Carbon::parse($row['at'])->locale('id')->translatedFormat('d M Y, H.i') }}</span>
                                {{-- Lencana status mengikuti perubahan status (tiruan) di browser --}}
                                @foreach ($tab['statuses'] as $value => $meta)
                                    <span x-show="(changed[{{ $id }}] ?? @js($row['status'])) === @js($value)"
                                          @if ($row['status'] !== $value) style="display: none" @endif
                                          class="inline-flex w-fit items-center rounded-[2px] px-2.5 py-1 text-[15px] font-semibold ring-1 {{ $tones[$meta['tone']] }}">{{ $meta['label'] }}</span>
                                @endforeach
                            </button>

                            <div id="row-{{ $id }}" x-show="open === {{ $id }}" style="display: none" class="border-t border-asd-line p-4 sm:p-5">
                                <dl class="grid gap-x-6 gap-y-4 text-base sm:grid-cols-2">
                                    @if ($key === 'registrations')
                                        <div><dt class="text-asd-muted">Kelas</dt><dd class="font-semibold">{{ $row['course'] }}</dd></div>
                                        <div><dt class="text-asd-muted">Orang tua/wali</dt><dd class="font-semibold">{{ $row['guardian'] ?? '–' }}</dd></div>
                                        <div><dt class="text-asd-muted">Email</dt><dd class="font-semibold break-all">{{ $row['email'] }}</dd></div>
                                    @else
                                        <div><dt class="text-asd-muted">Pemohon</dt><dd class="font-semibold">{{ $row['requester'] }}</dd></div>
                                        <div><dt class="text-asd-muted">Mata pelajaran</dt><dd class="font-semibold">{{ $row['subject'] }}</dd></div>
                                        <div><dt class="text-asd-muted">Wilayah</dt><dd class="font-semibold">{{ $row['region'] }}</dd></div>
                                        <div><dt class="text-asd-muted">Alamat</dt><dd class="font-semibold">{{ $row['address'] }}</dd></div>
                                        <div><dt class="text-asd-muted">Preferensi jadwal</dt><dd class="font-semibold">{{ $row['schedule'] }}</dd></div>
                                    @endif
                                    <div><dt class="text-asd-muted">No. WhatsApp</dt><dd class="font-semibold">{{ $row['phone'] }}</dd></div>
                                    @if ($row['notes'])
                                        <div class="sm:col-span-2"><dt class="text-asd-muted">Catatan</dt><dd>{{ $row['notes'] }}</dd></div>
                                    @endif
                                </dl>
                                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center">
                                    <a href="{{ $row['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary min-h-11 px-5 py-2.5 text-base">
                                        <x-icon name="whatsapp" class="size-4" /> Hubungi lewat WhatsApp
                                    </a>
                                    <label class="flex items-center gap-2 text-base">
                                        Ubah status
                                        <select @change="changed[{{ $id }}] = $event.target.value"
                                                class="asd-field min-h-11 w-auto py-2 text-base font-semibold">
                                            @foreach ($tab['statuses'] as $value => $meta)
                                                <option value="{{ $value }}" @selected($row['status'] === $value)>{{ $meta['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                    <span x-show="changed[{{ $id }}]" style="display: none" class="text-base text-asd-red-dark">Belum tersimpan (data tiruan)</span>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</x-layouts.admin>
