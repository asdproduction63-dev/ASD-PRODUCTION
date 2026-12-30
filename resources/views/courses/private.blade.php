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
        $input = 'w-full rounded-2xl bg-white/[0.04] px-4 py-3 text-white ring-1 ring-ink-line outline-none transition placeholder:text-neutral-500 focus:bg-white/[0.07] focus:ring-2 focus:ring-brand-yellow';
        $chip = 'inline-flex min-h-10 items-center gap-2 rounded-full px-4 text-sm font-semibold text-neutral-300 ring-1 ring-ink-line transition hover:ring-brand-yellow/50 peer-checked:bg-white/10 peer-checked:text-white peer-checked:ring-brand-yellow/70 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-yellow';
        $error = 'mt-1.5 text-sm text-red-300';
    @endphp

    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[28rem] rounded-full bg-brand-red/20 blur-3xl" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-brand-red to-brand-yellow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-6xl px-4 py-14 sm:px-6 md:py-20">
            <x-breadcrumb :items="[
                ['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')],
                ['label' => 'Kelas Private'],
            ]" />
            <h1 class="mt-4 text-6xl leading-none sm:text-7xl">Kelas Private <span class="text-gradient-flow">ke Rumah</span></h1>
            <p class="mt-5 max-w-2xl text-lg text-neutral-300">Guru datang langsung ke rumah siswa. Mata pelajaran, jenjang, dan jadwal menyesuaikan kebutuhanmu, lalu disepakati bersama lewat WhatsApp.</p>
            {{-- Jalur cepat (PRD): langsung ke WhatsApp dengan templat isian, tanpa formulir --}}
            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="#ajukan" class="btn-primary">
                    <x-icon name="arrow-right" class="size-5" /> Isi formulir pengajuan
                </a>
                <a href="{{ $quickWhatsappUrl }}" target="_blank" rel="noopener" class="btn-ghost">
                    <x-icon name="whatsapp" class="size-5" /> Jalur cepat lewat WhatsApp
                </a>
            </div>
            <p class="mt-3 text-sm text-neutral-400">Jalur cepat membuka chat {{ $whatsappDisplay }} dengan daftar isian yang tinggal kamu lengkapi.</p>

            <ol class="mt-8 grid max-w-3xl gap-3 text-sm sm:grid-cols-3" data-no-reveal>
                @foreach (['Isi formulir pengajuan', 'Admin menghubungi via WhatsApp', 'Guru datang sesuai jadwal'] as $step)
                    <li class="flex items-center gap-3 rounded-2xl bg-white/[0.03] p-3 ring-1 ring-ink-line">
                        <span class="grid size-8 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-red to-brand-yellow font-display text-lg text-ink">{{ $loop->iteration }}</span>
                        <span class="font-semibold text-white">{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- FORMULIR --}}
    <section id="ajukan" class="mx-auto max-w-3xl scroll-mt-24 px-4 py-12 sm:px-6 md:py-16">
        <div class="glass-panel relative rounded-3xl p-6 sm:p-8">
            @if ($ready)
                <x-form-success :title="'Pengajuan '.$ready['name'].' siap'" :message="$ready['message']" :reset-url="route('courses.private').'#ajukan'" reset-label="Ajukan untuk siswa lain">
                    Langkah terakhir: kirim pengajuan kelas private {{ $ready['subject'] }} lewat WhatsApp. Admin akan memastikan guru, jadwal, dan biaya bersamamu.
                    <x-slot:actions>
                        <a href="{{ $ready['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary">
                            <x-icon name="whatsapp" class="size-5" /> Kirim pengajuan lewat WhatsApp
                        </a>
                        <a href="{{ $ready['email_url'] }}" class="btn-ghost">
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
                        <h2 class="text-4xl leading-none">Ajukan <span class="text-gradient">kelas private</span></h2>
                        <p class="text-sm text-neutral-400">Kolom bertanda <span class="text-brand-yellow">*</span> wajib diisi.</p>
                    </div>

                    <x-form-alert :fields="[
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
                        <p class="flex items-center gap-2 text-xs font-semibold tracking-[0.2em] text-brand-yellow uppercase"><span class="font-display text-lg">1</span> Kebutuhan belajar</p>

                        <fieldset id="pv-subject" aria-describedby="pv-subject-error">
                            <legend class="mb-2 text-sm font-semibold text-white">Mata pelajaran <span class="text-brand-yellow" aria-hidden="true">*</span></legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($subjects as $subject)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="subject" value="{{ $subject['value'] }}" class="peer sr-only"
                                               x-model="fields.subject" @change="validate('subject'); errors.subject_other && validate('subject_other')"
                                               @checked($old['subject'] === $subject['value'])>
                                        <span class="{{ $chip }}"><x-icon :name="$subject['icon']" class="size-4" /> {{ $subject['value'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p id="pv-subject-error" class="{{ $error }}" x-text="errors.subject || ''" aria-live="polite">{{ $fieldErrors['subject'] ?? '' }}</p>
                        </fieldset>

                        <div x-show="fields.subject === options.other" @unless ($old['subject'] === $otherSubject) style="display: none" @endunless>
                            <label for="pv-subject_other" class="mb-1.5 block text-sm font-semibold text-white">Mata pelajaran lainnya <span class="text-brand-yellow" aria-hidden="true">*</span></label>
                            <input id="pv-subject_other" name="subject_other" type="text" maxlength="{{ $limits['subject'] }}" placeholder="Misalnya: Bahasa Arab, Fisika SMA"
                                   value="{{ $old['subject_other'] }}" x-model="fields.subject_other"
                                   @blur="validate('subject_other')" @input="revalidate('subject_other')"
                                   :aria-invalid="errors.subject_other ? 'true' : 'false'" aria-describedby="pv-subject_other-error"
                                   class="{{ $input }}" :class="errors.subject_other && 'ring-2! ring-brand-red!'">
                            <p id="pv-subject_other-error" class="{{ $error }}" x-text="errors.subject_other || ''" aria-live="polite">{{ $fieldErrors['subject_other'] ?? '' }}</p>
                        </div>

                        <fieldset id="pv-level" aria-describedby="pv-level-error">
                            <legend class="mb-2 text-sm font-semibold text-white">Jenjang siswa <span class="text-brand-yellow" aria-hidden="true">*</span></legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($levels as $lvl)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="level" value="{{ $lvl }}" class="peer sr-only" x-model="fields.level"
                                               @change="validate('level')" @checked($old['level'] === $lvl)>
                                        <span class="{{ $chip }}">{{ $lvl }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p id="pv-level-error" class="{{ $error }}" x-text="errors.level || ''" aria-live="polite">{{ $fieldErrors['level'] ?? '' }}</p>
                        </fieldset>

                        <div>
                            <label for="pv-region" class="mb-1.5 block text-sm font-semibold text-white">Wilayah <span class="text-brand-yellow" aria-hidden="true">*</span></label>
                            <input id="pv-region" name="region" type="text" autocomplete="address-level2" maxlength="{{ $limits['region'] }}"
                                   placeholder="Kecamatan dan kota, misalnya Ciputat, Tangerang Selatan" value="{{ $old['region'] }}" required aria-required="true"
                                   x-model="fields.region" @blur="validate('region')" @input="revalidate('region')"
                                   :aria-invalid="errors.region ? 'true' : 'false'" aria-describedby="pv-region-error pv-region-hint"
                                   class="{{ $input }}" :class="errors.region && 'ring-2! ring-brand-red!'">
                            <p id="pv-region-hint" class="mt-1 text-xs text-neutral-400">Jangkauan menyesuaikan ketersediaan guru di sekitar rumahmu.</p>
                            <p id="pv-region-error" class="{{ $error }}" x-text="errors.region || ''" aria-live="polite">{{ $fieldErrors['region'] ?? '' }}</p>
                        </div>
                    </div>

                    {{-- 2 · SISWA & ALAMAT --}}
                    <div class="space-y-5 border-t border-white/10 pt-8">
                        <p class="flex items-center gap-2 text-xs font-semibold tracking-[0.2em] text-brand-yellow uppercase"><span class="font-display text-lg">2</span> Siswa &amp; alamat</p>
                        <div>
                            <label for="pv-student_name" class="mb-1.5 block text-sm font-semibold text-white">Nama siswa <span class="text-brand-yellow" aria-hidden="true">*</span></label>
                            <input id="pv-student_name" name="student_name" type="text" maxlength="{{ $limits['name'] }}" placeholder="Nama lengkap siswa"
                                   value="{{ $old['student_name'] }}" required aria-required="true"
                                   x-model="fields.student_name" @blur="validate('student_name')" @input="revalidate('student_name')"
                                   :aria-invalid="errors.student_name ? 'true' : 'false'" aria-describedby="pv-student_name-error"
                                   class="{{ $input }}" :class="errors.student_name && 'ring-2! ring-brand-red!'">
                            <p id="pv-student_name-error" class="{{ $error }}" x-text="errors.student_name || ''" aria-live="polite">{{ $fieldErrors['student_name'] ?? '' }}</p>
                        </div>
                        <div>
                            <label for="pv-home_address" class="mb-1.5 block text-sm font-semibold text-white">Alamat rumah <span class="text-brand-yellow" aria-hidden="true">*</span></label>
                            <textarea id="pv-home_address" name="home_address" rows="3" autocomplete="street-address" maxlength="{{ $limits['address_max'] }}" required aria-required="true"
                                      placeholder="Jalan, nomor rumah, RT/RW, dan patokan bila ada"
                                      x-model="fields.home_address" @blur="validate('home_address')" @input="revalidate('home_address')"
                                      :aria-invalid="errors.home_address ? 'true' : 'false'" aria-describedby="pv-home_address-error"
                                      class="{{ $input }} resize-y" :class="errors.home_address && 'ring-2! ring-brand-red!'">{{ $old['home_address'] }}</textarea>
                            <p id="pv-home_address-error" class="{{ $error }}" x-text="errors.home_address || ''" aria-live="polite">{{ $fieldErrors['home_address'] ?? '' }}</p>
                        </div>
                    </div>

                    {{-- 3 · KONTAK & JADWAL --}}
                    <div class="space-y-5 border-t border-white/10 pt-8">
                        <p class="flex items-center gap-2 text-xs font-semibold tracking-[0.2em] text-brand-yellow uppercase"><span class="font-display text-lg">3</span> Kontak &amp; jadwal</p>
                        <div class="grid gap-5 sm:grid-cols-2" data-no-reveal>
                            @foreach ([
                                ['requester_name', 'Nama pemohon', 'text', 'name', 'Orang tua atau pemohon', true],
                                ['whatsapp', 'No. WhatsApp', 'tel', 'tel', '0812 3456 7890', true],
                                ['email', 'Email', 'email', 'email', 'nama@email.com', false],
                            ] as [$field, $label, $type, $autocomplete, $placeholder, $required])
                                <div @class(['sm:col-span-2' => $field === 'email'])>
                                    <label for="pv-{{ $field }}" class="mb-1.5 block text-sm font-semibold text-white">
                                        {{ $label }}
                                        @if ($required)<span class="text-brand-yellow" aria-hidden="true">*</span>@else<span class="font-normal text-neutral-400">(opsional)</span>@endif
                                    </label>
                                    <input id="pv-{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
                                           @if ($type === 'tel') inputmode="tel" @endif
                                           placeholder="{{ $placeholder }}" value="{{ $old[$field] }}"
                                           maxlength="{{ $limits[$field === 'requester_name' ? 'name' : $field] }}"
                                           @if ($required) required aria-required="true" @endif
                                           x-model="fields.{{ $field }}" @blur="validate('{{ $field }}')" @input="revalidate('{{ $field }}')"
                                           :aria-invalid="errors.{{ $field }} ? 'true' : 'false'" aria-describedby="pv-{{ $field }}-error"
                                           class="{{ $input }}" :class="errors.{{ $field }} && 'ring-2! ring-brand-red!'">
                                    <p id="pv-{{ $field }}-error" class="{{ $error }}" x-text="errors.{{ $field }} || ''" aria-live="polite">{{ $fieldErrors[$field] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>

                        <fieldset id="pv-preferred_days" aria-describedby="pv-preferred_days-error">
                            <legend class="mb-2 text-sm font-semibold text-white">Hari belajar <span class="font-normal text-neutral-400">(boleh lebih dari satu)</span> <span class="text-brand-yellow" aria-hidden="true">*</span></legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($days as $day)
                                    <label class="cursor-pointer">
                                        <input type="checkbox" name="preferred_days[]" value="{{ $day }}" class="peer sr-only"
                                               x-model="fields.preferred_days" @change="validate('preferred_days')"
                                               @checked(in_array($day, (array) $old['preferred_days'], true))>
                                        <span class="{{ $chip }}">{{ $day }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p id="pv-preferred_days-error" class="{{ $error }}" x-text="errors.preferred_days || ''" aria-live="polite">{{ $fieldErrors['preferred_days'] ?? '' }}</p>
                        </fieldset>

                        <fieldset id="pv-preferred_time" aria-describedby="pv-preferred_time-error">
                            <legend class="mb-2 text-sm font-semibold text-white">Waktu belajar <span class="text-brand-yellow" aria-hidden="true">*</span></legend>
                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4" data-no-reveal>
                                @foreach ($times as $time)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="preferred_time" value="{{ $time }}" class="peer sr-only"
                                               x-model="fields.preferred_time" @change="validate('preferred_time')" @checked($old['preferred_time'] === $time)>
                                        @php [$period, $hours] = array_pad(explode(' (', rtrim($time, ')'), 2), 2, ''); @endphp
                                        <span class="{{ str_replace('rounded-full', 'rounded-2xl', $chip) }} w-full flex-col justify-center gap-0 py-2 text-center leading-tight">
                                            {{ $period }}
                                            <span class="text-xs font-normal text-neutral-400">{{ $hours }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            <p id="pv-preferred_time-error" class="{{ $error }}" x-text="errors.preferred_time || ''" aria-live="polite">{{ $fieldErrors['preferred_time'] ?? '' }}</p>
                        </fieldset>

                        <div>
                            <label for="pv-notes" class="mb-1.5 block text-sm font-semibold text-white">Catatan <span class="font-normal text-neutral-400">(opsional)</span></label>
                            <textarea id="pv-notes" name="notes" rows="3" maxlength="{{ $limits['notes'] }}"
                                      placeholder="Misalnya: anak sudah bisa membaca Iqro 3, atau butuh pendampingan PR."
                                      x-model="fields.notes" @blur="validate('notes')" @input="revalidate('notes')"
                                      :aria-invalid="errors.notes ? 'true' : 'false'" aria-describedby="pv-notes-error"
                                      class="{{ $input }} resize-y">{{ $old['notes'] }}</textarea>
                            <p id="pv-notes-error" class="{{ $error }}" x-text="errors.notes || ''" aria-live="polite">{{ $fieldErrors['notes'] ?? '' }}</p>
                        </div>
                    </div>

                    <p class="flex gap-2 rounded-2xl bg-white/[0.03] p-4 text-xs text-neutral-400 ring-1 ring-ink-line">
                        <x-icon name="home" class="size-4 shrink-0 text-brand-yellow" />
                        Alamat rumah dan nomor WhatsApp hanya dipakai admin untuk menindaklanjuti pengajuan ini dan tidak pernah ditampilkan ke publik.
                    </p>

                    <x-privacy-note />

                    <button type="submit" class="btn-primary w-full" :disabled="sending" :class="sending && 'opacity-70'">
                        <span x-text="sending ? 'Memeriksa…' : 'Ajukan kelas private'">Ajukan kelas private</span>
                    </button>
                </form>
            @endif
        </div>

        <p class="mt-6 text-center text-sm text-neutral-400">
            Lebih suka ngobrol dulu?
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="font-semibold text-brand-yellow hover:underline">Tanya lewat WhatsApp</a>
            atau lihat <a href="{{ route('courses.index') }}" class="font-semibold text-brand-yellow hover:underline">kelas online</a>.
        </p>
    </section>
</x-layouts.app>
