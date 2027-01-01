<x-layouts.participant title="Kelas Saya" current="courses">
    <section class="bg-white pt-8 pb-20 text-asd-ink">
        <div class="asd-container">
            <x-breadcrumb light :items="[
                ['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')],
                ['label' => 'Kelas Saya'],
            ]" />
            <div class="mt-8 mb-10 flex flex-wrap items-end justify-between gap-x-10 gap-y-3">
                <div>
                    <p class="text-lg text-asd-muted">Halo, <strong class="font-semibold text-asd-ink">{{ $participant['name'] }}</strong></p>
                    <h1 class="asd-heading-section mt-1">Kelas Saya</h1>
                </div>
                <p class="text-base text-asd-muted">{{ $activeCount }} kelas aktif · {{ count($classes) }} total</p>
            </div>

            @if (count($classes))
                <ul data-no-reveal>
                    @foreach ($classes as $class)
                        @php $active = $class['status'] === 'active'; @endphp
                        <li class="grid items-center gap-x-10 gap-y-6 border-t border-asd-line-strong py-8 lg:grid-cols-[1.1fr_1.3fr_auto]">
                            <div>
                                <p class="text-base text-asd-muted">{{ $class['category_label'] }} · {{ $class['level'] }}</p>
                                <h2 class="asd-heading-card mt-1">{{ $class['title'] }}</h2>
                                @if ($active)
                                    <span class="mt-3 inline-block rounded-[2px] bg-asd-yellow px-2.5 py-1 text-[15px] font-semibold">Aktif</span>
                                @else
                                    <span class="mt-3 inline-block rounded-[2px] border border-asd-field px-2.5 py-1 text-[15px] font-semibold text-asd-muted">Akses berakhir</span>
                                @endif
                            </div>

                            <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-base">
                                <div><dt class="text-asd-muted">Jadwal</dt><dd class="font-semibold">{{ $class['schedule_note'] }}</dd></div>
                                <div><dt class="text-asd-muted">Materi</dt><dd class="font-semibold">{{ $class['material_count'] }} materi</dd></div>
                                <div><dt class="text-asd-muted">Terdaftar</dt><dd class="font-semibold">{{ $class['enrolled_label'] }}</dd></div>
                                <div><dt class="text-asd-muted">{{ $active ? 'Akses sampai' : 'Berakhir' }}</dt><dd class="font-semibold">{{ $class['expired_label'] ?? 'Tanpa batas' }}</dd></div>
                            </dl>

                            <div class="flex flex-wrap gap-3 lg:w-56 lg:flex-col">
                                @if ($active)
                                    @if ($class['materials_url'])
                                        <a href="{{ $class['materials_url'] }}" class="btn-dark"><x-icon name="book" class="size-5" /> Buka materi<span class="sr-only"> {{ $class['title'] }}</span></a>
                                    @endif
                                    <a href="{{ $class['url'] }}" class="btn-outline">Info kelas<span class="sr-only"> {{ $class['title'] }}</span></a>
                                @else
                                    <a href="{{ $class['renew_url'] }}" target="_blank" rel="noopener" class="btn-outline"><x-icon name="whatsapp" class="size-5" /> Perpanjang lewat WhatsApp</a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <x-empty-state icon="book" title="Belum ada kelas">
                    Kelas akan muncul di sini setelah pendaftaran Anda dikonfirmasi admin.
                    <x-slot:actions>
                        <a href="{{ route('courses.index') }}" class="btn-primary">Lihat kelas</a>
                    </x-slot:actions>
                </x-empty-state>
            @endif
        </div>
    </section>
</x-layouts.participant>
