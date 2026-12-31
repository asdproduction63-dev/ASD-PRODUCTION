@props(['services' => [], 'selected' => null])
{{--
    Formulir kontak dengan validasi di browser (resources/js/contact-form.js) dan di server
    (App\Http\Requests\ContactRequest). Kolom mengikuti tabel contact_messages.
    services = [['slug' => ..., 'name' => ...], ...] untuk pilihan "Layanan yang diminati".
--}}
@php
    $limits = \App\Http\Requests\ContactRequest::LIMITS;
    $ready = session('contact_ready');
    $fieldErrors = collect(['name', 'email', 'phone', 'service', 'message'])
        ->filter(fn ($f) => $errors->has($f))
        ->mapWithKeys(fn ($f) => [$f => $errors->first($f)])
        ->all();
    $old = [
        'name' => old('name'),
        'email' => old('email'),
        'phone' => old('phone'),
        'service' => old('service', $selected),
        'message' => old('message'),
    ];
    // Contoh isi pesan menyesuaikan layanan yang dipilih, supaya pesan lebih terarah.
    $placeholders = [
        '' => 'Apa yang ingin dibuat, untuk siapa, dan kapan dibutuhkan?',
        'belajar-yuk' => 'Nama siswa, jenjang, mata pelajaran, dan pilih kelas online atau guru datang ke rumah.',
        'desain-grafis' => 'Apa yang ingin dibuat (logo, poster, konten media sosial), untuk usaha apa, dan kapan dibutuhkan.',
        'pembuatan-website' => 'Jenis website, halaman yang dibutuhkan, dan contoh website yang Anda suka.',
        'fotografi' => 'Jenis sesi foto (produk, acara, potret), lokasi, tanggal, dan perkiraan jumlah foto.',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-[4px] border border-asd-line bg-white p-[clamp(22px,3vw,40px)] text-asd-ink']) }}>
    <h2 class="mb-5 font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.025em] text-asd-ink">Minta penawaran</h2>
    @if ($ready)
        {{-- Setelah lolos validasi: langkah terakhir mengirim pesan --}}
        <x-form-success light :title="'Terima kasih, '.$ready['name'].'!'" :message="$ready['message'] ?? null" :reset-url="url()->current().'#kontak'" reset-label="Tulis pesan lain">
            Pesan Anda sudah tersusun, tetapi belum terkirim. Langkah terakhir: kirim lewat WhatsApp atau email.
            <x-slot:actions>
                <a href="{{ $ready['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary">
                    <x-icon name="whatsapp" class="size-5" /> Kirim lewat WhatsApp
                </a>
                <a href="{{ $ready['email_url'] }}" class="btn-outline">
                    <x-icon name="mail" class="size-5" /> Kirim lewat email
                </a>
            </x-slot:actions>
        </x-form-success>
    @else
        <form method="POST" action="{{ route('contact.store') }}" novalidate
              x-data="contactForm({ limits: @js($limits), old: @js($old), errors: @js($fieldErrors) })"
              @submit="submit($event)"
              class="space-y-5" aria-describedby="contact-form-hint">
            @csrf
            <p id="contact-form-hint" class="text-[15px] text-asd-muted">Kolom bertanda <span class="text-asd-red">*</span> wajib diisi.</p>

            <x-form-alert light :fields="[
                'name' => ['id' => 'contact-name', 'label' => 'Nama'],
                'email' => ['id' => 'contact-email', 'label' => 'Email'],
                'phone' => ['id' => 'contact-phone', 'label' => 'No. WhatsApp'],
                'service' => ['id' => 'contact-service', 'label' => 'Layanan'],
                'message' => ['id' => 'contact-message', 'label' => 'Pesan'],
            ]" />

            {{-- Perangkap spam: tersembunyi dari pengunjung & pembaca layar --}}
            <div class="hidden" aria-hidden="true">
                <label for="contact-website">Website</label>
                <input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid gap-5 sm:grid-cols-2" data-no-reveal>
                @foreach ([
                    ['name', 'Nama', 'text', 'name', 'Nama lengkap', true],
                    ['email', 'Email', 'email', 'email', 'nama@email.com', true],
                ] as [$field, $label, $type, $autocomplete, $placeholder, $required])
                    <div>
                        <label for="contact-{{ $field }}" class="mb-2 block text-base font-semibold">
                            {{ $label }} @if ($required)<span class="text-asd-red" aria-hidden="true">*</span>@endif
                        </label>
                        <input id="contact-{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
                               placeholder="{{ $placeholder }}" value="{{ $old[$field] }}" maxlength="{{ $limits[$field] }}"
                               @if ($required) required aria-required="true" @endif
                               x-model="fields.{{ $field }}" @blur="validate('{{ $field }}')" @input="revalidate('{{ $field }}')"
                               :aria-invalid="errors.{{ $field }} ? 'true' : 'false'"
                               aria-describedby="contact-{{ $field }}-error"
                               class="asd-field">
                        <p id="contact-{{ $field }}-error" class="mt-1.5 text-base text-asd-red-dark" x-text="errors.{{ $field }} || ''" aria-live="polite">{{ $fieldErrors[$field] ?? '' }}</p>
                    </div>
                @endforeach

                <div class="sm:col-span-2">
                    <label for="contact-phone" class="mb-2 block text-base font-semibold">
                        No. WhatsApp <span class="font-normal text-asd-muted">(opsional)</span>
                    </label>
                    <input id="contact-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel"
                           placeholder="0812 3456 7890" value="{{ $old['phone'] }}" maxlength="{{ $limits['phone'] }}"
                           x-model="fields.phone" @blur="validate('phone')" @input="revalidate('phone')"
                           :aria-invalid="errors.phone ? 'true' : 'false'" aria-describedby="contact-phone-error"
                           class="asd-field">
                    <p id="contact-phone-error" class="mt-1.5 text-base text-asd-red-dark" x-text="errors.phone || ''" aria-live="polite">{{ $fieldErrors['phone'] ?? '' }}</p>
                </div>

            </div>

            {{-- PILIHAN LAYANAN: tombol radio asli (bisa dengan keyboard & tanpa JS), tampil sebagai kartu ikon --}}
            <fieldset id="contact-service" aria-describedby="contact-service-error">
                <legend class="mb-2 text-base font-semibold">
                    Layanan yang diminati <span class="font-normal text-asd-muted">(opsional)</span>
                </legend>
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3" data-no-reveal>
                    @foreach ([...$services, ['slug' => '', 'name' => 'Belum tahu', 'icon' => 'chat']] as $service)
                        @php $checked = (string) $old['service'] === $service['slug']; @endphp
                        <label class="relative cursor-pointer">
                            <input type="radio" name="service" value="{{ $service['slug'] }}" class="peer sr-only"
                                   x-model="fields.service" @checked($checked)>
                            <span class="flex h-full min-h-[52px] items-center gap-2.5 rounded-[2px] border border-asd-field px-3 py-2.5 text-base font-medium transition-colors hover:border-asd-ink peer-checked:border-asd-ink peer-checked:bg-asd-ink peer-checked:text-white peer-focus-visible:outline-3 peer-focus-visible:outline-offset-3 peer-focus-visible:outline-asd-focus">
                                <x-icon :name="$service['icon'] ?? 'pen'" class="size-5 shrink-0" />
                                <span class="leading-tight">{{ $service['name'] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <p id="contact-service-error" class="mt-1.5 text-base text-asd-red-dark" x-text="errors.service || ''" aria-live="polite">{{ $fieldErrors['service'] ?? '' }}</p>
            </fieldset>

            <div>
                <div class="mb-1.5 flex items-baseline justify-between gap-3">
                    <label for="contact-message" class="text-base font-semibold">Pesan <span class="text-asd-red" aria-hidden="true">*</span></label>
                    <span class="text-[15px] text-asd-muted" aria-hidden="true">
                        <span x-text="messageLength">{{ mb_strlen((string) $old['message']) }}</span>/{{ $limits['message_max'] }}
                    </span>
                </div>
                <textarea id="contact-message" name="message" rows="5" required aria-required="true" maxlength="{{ $limits['message_max'] }}"
                          placeholder="{{ $placeholders[$old['service'] ?? ''] ?? $placeholders[''] }}"
                          :placeholder="(@js($placeholders))[fields.service] ?? @js($placeholders[''])"
                          x-model="fields.message" @blur="validate('message')" @input="revalidate('message')"
                          :aria-invalid="errors.message ? 'true' : 'false'" aria-describedby="contact-message-error"
                          class="asd-field resize-y">{{ $old['message'] }}</textarea>
                <p id="contact-message-error" class="mt-1.5 text-base text-asd-red-dark" x-text="errors.message || ''" aria-live="polite">{{ $fieldErrors['message'] ?? '' }}</p>
            </div>

            <x-privacy-note light />

            <button type="submit" class="btn-primary w-full" :disabled="sending" :class="sending && 'opacity-70'">
                <x-icon name="arrow-right" class="size-5" x-show="!sending" />
                <span x-text="sending ? 'Memeriksa…' : 'Kirim pesan'">Kirim pesan</span>
            </button>
            <p class="text-[15px] leading-[1.5] text-asd-muted">Setelah ini pesan tersusun otomatis, Anda tinggal mengirimnya lewat WhatsApp atau email.</p>
        </form>
    @endif
</div>
