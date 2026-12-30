@props(['course', 'levels'])
{{--
    Formulir pendaftaran kelas online Belajar Yuk!!. Validasi di browser (resources/js/registration-form.js)
    dan di server (App\Http\Requests\CourseRegistrationRequest).
--}}
@php
    $limits = \App\Http\Requests\CourseRegistrationRequest::LIMITS;
    $ready = session('registration_ready');
    $names = ['student_name', 'guardian_name', 'email', 'phone', 'level', 'notes'];
    $fieldErrors = collect($names)->filter(fn ($f) => $errors->has($f))->mapWithKeys(fn ($f) => [$f => $errors->first($f)])->all();
    $old = collect($names)->mapWithKeys(fn ($f) => [$f => old($f)])->all();
    $old['level'] ??= $course['level'];
    $input = 'w-full rounded-2xl bg-white/[0.04] px-4 py-3 text-white ring-1 ring-ink-line outline-none transition placeholder:text-neutral-500 focus:bg-white/[0.07] focus:ring-2 focus:ring-brand-yellow';
    $invalid = "'ring-2! ring-brand-red!'";
@endphp

<div {{ $attributes->merge(['class' => 'glass-panel relative rounded-3xl p-6 sm:p-8']) }}>
    @if ($ready)
        <x-form-success :title="'Data '.$ready['name'].' siap'" :message="$ready['message'] ?? null" :reset-url="route('courses.show', $course['slug']).'#daftar'" reset-label="Daftarkan peserta lain">
            Langkah terakhir: kirim data pendaftaran kelas {{ $ready['course'] }} lewat WhatsApp atau email. Admin akan mengonfirmasi jadwal dan pembayaran.
            <x-slot:actions>
                <a href="{{ $ready['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary">
                    <x-icon name="whatsapp" class="size-5" /> Kirim pendaftaran lewat WhatsApp
                </a>
                <a href="{{ $ready['email_url'] }}" class="btn-ghost">
                    <x-icon name="mail" class="size-5" /> Kirim lewat email
                </a>
            </x-slot:actions>
        </x-form-success>
    @else
        <form method="POST" action="{{ route('courses.register', $course['slug']) }}" novalidate
              x-data="registrationForm({ limits: @js($limits), levels: @js($levels), old: @js($old), errors: @js($fieldErrors) })"
              @submit="submit($event)" class="space-y-5">
            @csrf
            <p class="text-sm text-neutral-400">Kolom bertanda <span class="text-brand-yellow">*</span> wajib diisi.</p>

            <x-form-alert :fields="[
                'student_name' => ['id' => 'reg-student_name', 'label' => 'Nama peserta'],
                'guardian_name' => ['id' => 'reg-guardian_name', 'label' => 'Nama orang tua/wali'],
                'email' => ['id' => 'reg-email', 'label' => 'Email'],
                'phone' => ['id' => 'reg-phone', 'label' => 'No. WhatsApp'],
                'level' => ['id' => 'reg-level', 'label' => 'Jenjang'],
                'notes' => ['id' => 'reg-notes', 'label' => 'Catatan'],
            ]" />

            {{-- Perangkap spam --}}
            <div class="hidden" aria-hidden="true">
                <label for="reg-website">Website</label>
                <input id="reg-website" type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid gap-5 sm:grid-cols-2" data-no-reveal>
                @foreach ([
                    ['student_name', 'Nama peserta', 'text', 'name', 'Nama lengkap peserta', true, null],
                    ['guardian_name', 'Nama orang tua/wali', 'text', 'off', 'Untuk peserta anak', false, null],
                    ['email', 'Email', 'email', 'email', 'nama@email.com', true, 'Untuk akun peserta setelah terdaftar.'],
                    ['phone', 'No. WhatsApp', 'tel', 'tel', '0812 3456 7890', true, 'Admin mengonfirmasi jadwal lewat nomor ini.'],
                ] as [$field, $label, $type, $autocomplete, $placeholder, $required, $hint])
                    <div>
                        <label for="reg-{{ $field }}" class="mb-1.5 block text-sm font-semibold text-white">
                            {{ $label }}
                            @if ($required)<span class="text-brand-yellow" aria-hidden="true">*</span>@else<span class="font-normal text-neutral-400">(opsional)</span>@endif
                        </label>
                        <input id="reg-{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
                               @if ($type === 'tel') inputmode="tel" @endif
                               placeholder="{{ $placeholder }}" value="{{ $old[$field] }}" maxlength="{{ $limits[$field === 'student_name' || $field === 'guardian_name' ? 'name' : $field] }}"
                               @if ($required) required aria-required="true" @endif
                               x-model="fields.{{ $field }}" @blur="validate('{{ $field }}')" @input="revalidate('{{ $field }}')"
                               :aria-invalid="errors.{{ $field }} ? 'true' : 'false'"
                               aria-describedby="reg-{{ $field }}-error{{ $hint ? ' reg-'.$field.'-hint' : '' }}"
                               class="{{ $input }}" :class="errors.{{ $field }} && {{ $invalid }}">
                        @if ($hint)
                            <p id="reg-{{ $field }}-hint" class="mt-1 text-xs text-neutral-400">{{ $hint }}</p>
                        @endif
                        <p id="reg-{{ $field }}-error" class="mt-1.5 text-sm text-red-300" x-text="errors.{{ $field }} || ''" aria-live="polite">{{ $fieldErrors[$field] ?? '' }}</p>
                    </div>
                @endforeach
            </div>

            <fieldset id="reg-level" aria-describedby="reg-level-error">
                <legend class="mb-2 text-sm font-semibold text-white">Jenjang peserta <span class="text-brand-yellow" aria-hidden="true">*</span></legend>
                <div class="flex flex-wrap gap-2">
                    @foreach ($levels as $lvl)
                        <label class="cursor-pointer">
                            <input type="radio" name="level" value="{{ $lvl }}" class="peer sr-only" x-model="fields.level"
                                   @change="validate('level')" @checked($old['level'] === $lvl)>
                            <span class="inline-flex min-h-10 items-center rounded-full px-4 text-sm font-semibold text-neutral-300 ring-1 ring-ink-line transition peer-checked:bg-white/10 peer-checked:text-white peer-checked:ring-brand-yellow/70 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-yellow hover:ring-brand-yellow/50">{{ $lvl }}</span>
                        </label>
                    @endforeach
                </div>
                <p id="reg-level-error" class="mt-1.5 text-sm text-red-300" x-text="errors.level || ''" aria-live="polite">{{ $fieldErrors['level'] ?? '' }}</p>
            </fieldset>

            <div>
                <label for="reg-notes" class="mb-1.5 block text-sm font-semibold text-white">Catatan <span class="font-normal text-neutral-400">(opsional)</span></label>
                <textarea id="reg-notes" name="notes" rows="3" maxlength="{{ $limits['notes'] }}"
                          placeholder="Misalnya: sudah sampai Iqro jilid 3, atau ingin fokus persiapan ujian."
                          x-model="fields.notes" @blur="validate('notes')" @input="revalidate('notes')"
                          :aria-invalid="errors.notes ? 'true' : 'false'" aria-describedby="reg-notes-error"
                          class="{{ $input }} resize-y" :class="errors.notes && {{ $invalid }}">{{ $old['notes'] }}</textarea>
                <p id="reg-notes-error" class="mt-1.5 text-sm text-red-300" x-text="errors.notes || ''" aria-live="polite">{{ $fieldErrors['notes'] ?? '' }}</p>
            </div>

            <x-privacy-note />

            <button type="submit" class="btn-primary w-full" :disabled="sending" :class="sending && 'opacity-70'">
                {{-- @js: judul kelas bisa memuat tanda petik (mis. Al-Qur'an) --}}
                <span x-text="sending ? 'Memeriksa…' : @js('Daftar kelas '.$course['title'])">Daftar kelas {{ $course['title'] }}</span>
            </button>
        </form>
    @endif
</div>
