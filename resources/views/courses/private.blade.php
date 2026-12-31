<x-layouts.app
    title="Kelas Private ke Rumah | Belajar Yuk!! | ASD Production"
    description="Ajukan kelas private Belajar Yuk!!: guru datang ke rumah siswa untuk mengaji, tahsin, hafalan, matematika, IPA, atau bahasa Inggris. Jadwal disepakati bersama.">

    @php
        $limits = \App\Http\Requests\PrivateClassRequest::LIMITS;
        $ready = session('private_ready');
        $names = ['subject', 'subject_other', 'level', 'region', 'student_name', 'home_address', 'requester_name', 'whatsapp', 'email', 'preferred_days', 'preferred_time', 'notes'];
        $fieldErrors = collect($names)
            ->mapWithKeys(fn ($f) => [$f => $errors->first($f) ?: $errors->first($f.'.*')])
            ->filter()
            ->all();
        $old = collect($names)->mapWithKeys(fn ($f) => [$f => old($f)])->all();
        $old['preferred_days'] ??= [];
        $options = [
            'subjects' => array_column($subjects, 'value'),
            'other' => $otherSubject,
            'levels' => $levels,
            'times' => $times,
        ];
        $error = 'mt-1.5 text-base text-asd-red-dark';
    @endphp

    <x-page-opener learn :crumbs="[['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')], ['label' => 'Kelas private']]"
        heading="Kelas private ke rumah"
        lead="Guru datang langsung ke rumah siswa. Mata pelajaran, jenjang, dan jadwal menyesuaikan kebutuhan Anda, lalu disepakati bersama lewat WhatsApp.">
        <a href="#ajukan" class="btn-dark">Isi formulir pengajuan</a>
        <a href="{{ $quickWhatsappUrl }}" target="_blank" rel="noopener" class="btn-light">
            <x-icon name="whatsapp" class="size-5" /> Jalur cepat lewat WhatsApp
        </a>
        <x-slot:below>Jalur cepat membuka chat {{ $whatsappDisplay }} dengan daftar isian yang tinggal Anda lengkapi.</x-slot:below>
    </x-page-opener>

    {{-- LANGKAH + FORMULIR --}}
    <section class="asd-section bg-asd-mist text-asd-ink" data-no-reveal>
        <div class="asd-container grid items-start gap-x-16 gap-y-12 lg:grid-cols-[1fr_2fr]">
            <div class="lg:sticky lg:top-24">
                <h2 class="asd-heading-section">Cara pengajuan</h2>
                <ol class="mt-7">
                    @foreach (['Isi formulir pengajuan', 'Admin menghubungi via WhatsApp', 'Guru datang sesuai jadwal'] as $step)
                        <li class="border-t border-asd-line-strong py-[15px] text-lg font-medium">{{ $loop->iteration }}. {{ $step }}</li>
                    @endforeach
                </ol>
                <p class="border-t border-asd-line-strong pt-4 text-[17px] leading-[1.6] text-asd-muted">
                    Lebih suka bertanya dulu?
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="font-semibold text-asd-red-dark underline underline-offset-4">Tanya lewat WhatsApp</a>
                    atau lihat <a href="{{ route('courses.index') }}" class="font-semibold text-asd-red-dark underline underline-offset-4">kelas online</a>.
                </p>
            </div>
            <div id="ajukan" class="scroll-mt-24 rounded-[4px] border border-asd-line bg-white p-[clamp(22px,3vw,40px)]">
            @if ($ready)
                <x-form-success light :title="'Pengajuan '.$ready['name'].' siap'" :message="$ready['message']" :reset-url="route('courses.private').'#ajukan'" reset-label="Ajukan untuk siswa lain">
                    Langkah terakhir: kirim pengajuan kelas private {{ $ready['subject'] }} lewat WhatsApp. Admin akan memastikan guru, jadwal, dan biaya bersama Anda.
                    <x-slot:actions>
                        <a href="{{ $ready['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary">
                            <x-icon name="whatsapp" class="size-5" /> Kirim pengajuan lewat WhatsApp
                        </a>
                        <a href="{{ $ready['email_url'] }}" class="btn-outline">
                            <x-icon name="mail" class="size-5" /> Kirim lewat email
                        </a>
                    </x-slot:actions>
                </x-form-success>
            @else
                <form method="POST" action="{{ route('courses.private.store') }}" novalidate
                      x-data="privateClassForm({ limits: @js($limits), options: @js($options), old: @js($old), errors: @js($fieldErrors) })"
                      @submit="submit($event)" class="space-y-8">
                    @csrf
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                        <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.025em] text-asd-ink">Ajukan kelas private</h2>
                        <p class="text-[15px] text-asd-muted">Kolom bertanda <span class="text-asd-red">*</span> wajib diisi.</p>
                    </div>

                    <x-form-alert light :fields="[
                        'subject' => ['id' => 'pv-subject', 'label' => 'Mata pelajaran'],
                        'subject_other' => ['id' => 'pv-subject_other', 'label' => 'Mata pelajaran lainnya'],
                        'level' => ['id' => 'pv-level', 'label' => 'Jenjang siswa'],
                        'region' => ['id' => 'pv-region', 'label' => 'Wilayah'],
                        'student_name' => ['id' => 'pv-student_name', 'label' => 'Nama siswa'],
                        'home_address' => ['id' => 'pv-home_address', 'label' => 'Alamat rumah'],
                        'requester_name' => ['id' => 'pv-requester_name', 'label' => 'Nama pemohon'],
                        'whatsapp' => ['id' => 'pv-whatsapp', 'label' => 'No. WhatsApp'],
                        'email' => ['id' => 'pv-email', 'label' => 'Email'],
                        'preferred_days' => ['id' => 'pv-preferred_days', 'label' => 'Hari belajar'],
                        'preferred_time' => ['id' => 'pv-preferred_time', 'label' => 'Waktu belajar'],
                        'notes' => ['id' => 'pv-notes', 'label' => 'Catatan'],
                    ]" />

                    <div class="hidden" aria-hidden="true">
                        <label for="pv-website">Website</label>
                        <input id="pv-website" type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    {{-- 1 · KEBUTUHAN BELAJAR --}}
                    <div class="space-y-5">
                        <h3 class="asd-heading-item">1. Kebutuhan belajar</h3>

                        <fieldset id="pv-subject" aria-describedby="pv-subject-error">
                            <legend class="mb-2 text-base font-semibold">Mata pelajaran <span class="text-asd-red" aria-hidden="true">*</span></legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($subjects as $subject)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="subject" value="{{ $subject['value'] }}" class="peer sr-only"
                                               x-model="fields.subject" @change="validate('subject'); errors.subject_other && validate('subject_other')"
                                               @checked($old['subject'] === $subject['value'])>
                                        <span class="asd-chip"><x-icon :name="$subject['icon']" class="size-4" /> {{ $subject['value'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p id="pv-subject-error" class="{{ $error }}" x-text="errors.subject || ''" aria-live="polite">{{ $fieldErrors['subject'] ?? '' }}</p>
                        </fieldset>

                        <div x-show="fields.subject === options.other" @unless ($old['subject'] === $otherSubject) style="display: none" @endunless>
                            <label for="pv-subject_other" class="mb-2 block text-base font-semibold">Mata pelajaran lainnya <span class="text-asd-red" aria-hidden="true">*</span></label>
                            <input id="pv-subject_other" name="subject_other" type="text" maxlength="{{ $limits['subject'] }}" placeholder="Misalnya: Bahasa Arab, Fisika SMA"
                                   value="{{ $old['subject_other'] }}" x-model="fields.subject_other"
                                   @blur="validate('subject_other')" @input="revalidate('subject_other')"
                                   :aria-invalid="errors.subject_other ? 'true' : 'false'" aria-describedby="pv-subject_other-error"
                                   class="asd-field">
                            <p id="pv-subject_other-error" class="{{ $error }}" x-text="errors.subject_other || ''" aria-live="polite">{{ $fieldErrors['subject_other'] ?? '' }}</p>
                        </div>

                        <fieldset id="pv-level" aria-describedby="pv-level-error">
                            <legend class="mb-2 text-base font-semibold">Jenjang siswa <span class="text-asd-red" aria-hidden="true">*</span></legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($levels as $lvl)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="level" value="{{ $lvl }}" class="peer sr-only" x-model="fields.level"
                                               @change="validate('level')" @checked($old['level'] === $lvl)>
                                        <span class="asd-chip">{{ $lvl }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p id="pv-level-error" class="{{ $error }}" x-text="errors.level || ''" aria-live="polite">{{ $fieldErrors['level'] ?? '' }}</p>
                        </fieldset>

                        <div>
                            <label for="pv-region" class="mb-2 block text-base font-semibold">Wilayah <span class="text-asd-red" aria-hidden="true">*</span></label>
                            <input id="pv-region" name="region" type="text" autocomplete="address-level2" maxlength="{{ $limits['region'] }}"
                                   placeholder="Kecamatan dan kota, misalnya Ciputat, Tangerang Selatan" value="{{ $old['region'] }}" required aria-required="true"
                                   x-model="fields.region" @blur="validate('region')" @input="revalidate('region')"
                                   :aria-invalid="errors.region ? 'true' : 'false'" aria-describedby="pv-region-error pv-region-hint"
                                   class="asd-field">
                            <p id="pv-region-hint" class="mt-1.5 text-[15px] text-asd-muted">Jangkauan menyesuaikan ketersediaan guru di sekitar rumah Anda.</p>
                            <p id="pv-region-error" class="{{ $error }}" x-text="errors.region || ''" aria-live="polite">{{ $fieldErrors['region'] ?? '' }}</p>
                        </div>
                    </div>

                    {{-- 2 · SISWA & ALAMAT --}}
                    <div class="space-y-5 border-t border-asd-line pt-8">
                        <h3 class="asd-heading-item">2. Siswa &amp; alamat</h3>
                        <div>
                            <label for="pv-student_name" class="mb-2 block text-base font-semibold">Nama siswa <span class="text-asd-red" aria-hidden="true">*</span></label>
                            <input id="pv-student_name" name="student_name" type="text" maxlength="{{ $limits['name'] }}" placeholder="Nama lengkap siswa"
                                   value="{{ $old['student_name'] }}" required aria-required="true"
                                   x-model="fields.student_name" @blur="validate('student_name')" @input="revalidate('student_name')"
                                   :aria-invalid="errors.student_name ? 'true' : 'false'" aria-describedby="pv-student_name-error"
                                   class="asd-field">
                            <p id="pv-student_name-error" class="{{ $error }}" x-text="errors.student_name || ''" aria-live="polite">{{ $fieldErrors['student_name'] ?? '' }}</p>
                        </div>
                        <div>
                            <label for="pv-home_address" class="mb-2 block text-base font-semibold">Alamat rumah <span class="text-asd-red" aria-hidden="true">*</span></label>
                            <textarea id="pv-home_address" name="home_address" rows="3" autocomplete="street-address" maxlength="{{ $limits['address_max'] }}" required aria-required="true"
                                      placeholder="Jalan, nomor rumah, RT/RW, dan patokan bila ada"
                                      x-model="fields.home_address" @blur="validate('home_address')" @input="revalidate('home_address')"
                                      :aria-invalid="errors.home_address ? 'true' : 'false'" aria-describedby="pv-home_address-error"
                                      class="asd-field resize-y">{{ $old['home_address'] }}</textarea>
                            <p id="pv-home_address-error" class="{{ $error }}" x-text="errors.home_address || ''" aria-live="polite">{{ $fieldErrors['home_address'] ?? '' }}</p>
                        </div>
                    </div>

                    {{-- 3 · KONTAK & JADWAL --}}
                    <div class="space-y-5 border-t border-asd-line pt-8">
                        <h3 class="asd-heading-item">3. Kontak &amp; jadwal</h3>
                        <div class="grid gap-5 sm:grid-cols-2" data-no-reveal>
                            @foreach ([
                                ['requester_name', 'Nama pemohon', 'text', 'name', 'Orang tua atau pemohon', true],
                                ['whatsapp', 'No. WhatsApp', 'tel', 'tel', '0812 3456 7890', true],
                                ['email', 'Email', 'email', 'email', 'nama@email.com', false],
                            ] as [$field, $label, $type, $autocomplete, $placeholder, $required])
                                <div @class(['sm:col-span-2' => $field === 'email'])>
                                    <label for="pv-{{ $field }}" class="mb-2 block text-base font-semibold">
                                        {{ $label }}
                                        @if ($required)<span class="text-asd-red" aria-hidden="true">*</span>@else<span class="font-normal text-asd-muted">(opsional)</span>@endif
                                    </label>
                                    <input id="pv-{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
                                           @if ($type === 'tel') inputmode="tel" @endif
                                           placeholder="{{ $placeholder }}" value="{{ $old[$field] }}"
                                           maxlength="{{ $limits[$field === 'requester_name' ? 'name' : $field] }}"
                                           @if ($required) required aria-required="true" @endif
                                           x-model="fields.{{ $field }}" @blur="validate('{{ $field }}')" @input="revalidate('{{ $field }}')"
                                           :aria-invalid="errors.{{ $field }} ? 'true' : 'false'" aria-describedby="pv-{{ $field }}-error"
                                           class="asd-field">
                                    <p id="pv-{{ $field }}-error" class="{{ $error }}" x-text="errors.{{ $field }} || ''" aria-live="polite">{{ $fieldErrors[$field] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>

                        <fieldset id="pv-preferred_days" aria-describedby="pv-preferred_days-error">
                            <legend class="mb-2 text-base font-semibold">Hari belajar <span class="font-normal text-asd-muted">(boleh lebih dari satu)</span> <span class="text-asd-red" aria-hidden="true">*</span></legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($days as $day)
                                    <label class="cursor-pointer">
                                        <input type="checkbox" name="preferred_days[]" value="{{ $day }}" class="peer sr-only"
                                               x-model="fields.preferred_days" @change="validate('preferred_days')"
                                               @checked(in_array($day, (array) $old['preferred_days'], true))>
                                        <span class="asd-chip">{{ $day }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p id="pv-preferred_days-error" class="{{ $error }}" x-text="errors.preferred_days || ''" aria-live="polite">{{ $fieldErrors['preferred_days'] ?? '' }}</p>
                        </fieldset>

                        <fieldset id="pv-preferred_time" aria-describedby="pv-preferred_time-error">
                            <legend class="mb-2 text-base font-semibold">Waktu belajar <span class="text-asd-red" aria-hidden="true">*</span></legend>
                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4" data-no-reveal>
                                @foreach ($times as $time)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="preferred_time" value="{{ $time }}" class="peer sr-only"
                                               x-model="fields.preferred_time" @change="validate('preferred_time')" @checked($old['preferred_time'] === $time)>
                                        @php [$period, $hours] = array_pad(explode(' (', rtrim($time, ')'), 2), 2, ''); @endphp
                                        <span class="asd-chip w-full flex-col justify-center gap-0! text-center leading-tight">
                                            {{ $period }}
                                            <span class="text-[15px] font-normal">{{ $hours }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            <p id="pv-preferred_time-error" class="{{ $error }}" x-text="errors.preferred_time || ''" aria-live="polite">{{ $fieldErrors['preferred_time'] ?? '' }}</p>
                        </fieldset>

                        <div>
                            <label for="pv-notes" class="mb-2 block text-base font-semibold">Catatan <span class="font-normal text-asd-muted">(opsional)</span></label>
                            <textarea id="pv-notes" name="notes" rows="3" maxlength="{{ $limits['notes'] }}"
                                      placeholder="Misalnya: anak sudah bisa membaca Iqro 3, atau butuh pendampingan PR."
                                      x-model="fields.notes" @blur="validate('notes')" @input="revalidate('notes')"
                                      :aria-invalid="errors.notes ? 'true' : 'false'" aria-describedby="pv-notes-error"
                                      class="asd-field resize-y">{{ $old['notes'] }}</textarea>
                            <p id="pv-notes-error" class="{{ $error }}" x-text="errors.notes || ''" aria-live="polite">{{ $fieldErrors['notes'] ?? '' }}</p>
                        </div>
                    </div>

                    <p class="flex gap-2.5 rounded-[2px] bg-asd-mist p-4 text-[15px] leading-[1.5] text-asd-muted">
                        <x-icon name="home" class="mt-0.5 size-4 shrink-0 text-asd-red" />
                        Alamat rumah dan nomor WhatsApp hanya dipakai admin untuk menindaklanjuti pengajuan ini dan tidak pernah ditampilkan ke publik.
                    </p>

                    <x-privacy-note light />

                    <button type="submit" class="btn-primary w-full" :disabled="sending" :class="sending && 'opacity-70'">
                        <span x-text="sending ? 'Memeriksa…' : 'Ajukan kelas private'">Ajukan kelas private</span>
                    </button>
                </form>
            @endif
            </div>
        </div>
    </section>
</x-layouts.app>
