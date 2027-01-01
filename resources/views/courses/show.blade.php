<x-layouts.app
    :title="$course['title'].' | Kelas Belajar Yuk!! | ASD Production'"
    :description="$course['description']">

    <x-page-opener learn :heading="$course['title']" :lead="$course['description']"
        :crumbs="[
            ['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')],
            ['label' => 'Kelas online', 'href' => route('courses.index')],
            ['label' => $course['title']],
        ]" />

    {{-- MATERI + INFO KELAS --}}
    <section class="asd-section bg-white text-asd-ink" data-no-reveal>
        <div class="asd-container grid items-start gap-x-[72px] gap-y-12 lg:grid-cols-[1.4fr_1fr]">
            <div>
                <h2 class="asd-heading-section mb-7">Yang dipelajari</h2>
                <x-check-list :items="$course['topics']" />
            </div>

            {{-- Di HP tampil paling atas, supaya harga dan tombol daftar langsung terlihat --}}
            <aside class="max-lg:order-first" aria-label="Info kelas">
                <div class="rounded-[4px] border border-asd-line p-[clamp(22px,3vw,32px)]">
                    <x-course-price :price="$course['price']" size="lg" caption class="block" />
                    <dl class="mt-6">
                        @foreach ([
                            ['Jenjang', $course['level']],
                            ['Jadwal', $course['schedule_note']],
                            ['Durasi sesi', $course['session_duration_minutes'].' menit'],
                            ['Mata pelajaran', $course['subject']],
                        ] as [$label, $value])
                            <div class="flex items-start justify-between gap-4 border-t border-asd-line py-3 text-[17px]">
                                <dt class="text-asd-muted">{{ $label }}</dt>
                                <dd class="text-right font-semibold">{{ $value }}</dd>
                            </div>
                        @endforeach
                        <div class="flex items-center justify-between gap-4 border-y border-asd-line py-1 text-[17px]">
                            <dt class="text-asd-muted">Kategori</dt>
                            <dd><a href="{{ $categoryUrl }}" class="inline-flex min-h-11 items-center text-right font-semibold text-asd-red-dark underline underline-offset-4">{{ $course['category_label'] }}</a></dd>
                        </div>
                    </dl>
                    <div class="mt-6 flex flex-col gap-3">
                        <a href="#daftar" class="btn-primary">Daftar kelas ini</a>
                        <a href="{{ $course['ask']['whatsapp'] }}" target="_blank" rel="noopener" class="btn-outline"><x-icon name="chat" class="size-5" /> Tanya harga lewat WhatsApp</a>
                        <a href="{{ $course['ask']['email'] }}" class="btn-outline"><x-icon name="mail" class="size-5" /> Tanya harga lewat email</a>
                        <a href="{{ $course['whatsapp_url'] }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center justify-center text-center text-base font-semibold text-asd-red-dark underline-offset-4 hover:underline">Atau langsung daftar lewat WhatsApp</a>
                    </div>
                </div>
                <x-arrow-link class="mt-3" :href="$privateUrl">Mau guru datang ke rumah? Kelas private</x-arrow-link>
            </aside>
        </div>
    </section>

    {{-- PENDAFTARAN --}}
    <section id="daftar" class="asd-section scroll-mt-14 bg-asd-mist text-asd-ink" data-no-reveal>
        <div class="asd-container grid items-start gap-x-16 gap-y-12 lg:grid-cols-[1fr_2fr]">
            <div class="lg:sticky lg:top-24">
                <h2 class="asd-heading-section">Daftar kelas ini</h2>
                <ol class="mt-7 text-lg leading-[1.45] [&>li]:border-t [&>li]:border-asd-line-strong [&>li]:py-[15px]">
                    <li>1. Isi data peserta di formulir.</li>
                    <li>2. Kirim lewat WhatsApp atau email.</li>
                    <li>3. Admin mengonfirmasi jadwal dan pembayaran.</li>
                    <li>4. Terima akun, lalu <a href="{{ route('participant.login') }}" class="font-semibold text-asd-red-dark underline underline-offset-4">masuk area belajar</a>.</li>
                </ol>
            </div>
            <x-course-registration-form :course="$course" :levels="$levels" />
        </div>
    </section>

    {{-- KELAS LAIN --}}
    @if (count($related))
        <section id="lainnya" class="asd-section bg-white text-asd-ink">
            <div class="asd-container">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-x-10 gap-y-3">
                    <h2 class="asd-heading-section">Kelas lainnya</h2>
                    <x-arrow-link :href="route('courses.index')">Semua kelas</x-arrow-link>
                </div>
                <div class="border-t-2 border-asd-ink">
                    @foreach ($related as $item)
                        <x-course-row :course="$item">
                            <x-arrow-link :href="$item['url']">Detail <span class="sr-only">kelas {{ $item['title'] }}</span></x-arrow-link>
                        </x-course-row>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
