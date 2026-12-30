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
        '' => 'Ceritakan kebutuhanmu: apa yang ingin dibuat, untuk siapa, dan kapan dibutuhkan.',
        'belajar-yuk' => 'Nama siswa, jenjang, mata pelajaran, dan pilih kelas online atau guru datang ke rumah.',
        'desain-grafis' => 'Apa yang ingin dibuat (logo, poster, konten media sosial), untuk usaha apa, dan kapan dibutuhkan.',
        'pembuatan-website' => 'Jenis website, halaman yang dibutuhkan, dan contoh website yang kamu suka.',
        'fotografi' => 'Jenis sesi foto (produk, acara, potret), lokasi, tanggal, dan perkiraan jumlah foto.',
    ];
    $input = 'w-full rounded-2xl bg-white/[0.04] px-4 py-3 text-white ring-1 ring-ink-line outline-none transition placeholder:text-neutral-500 focus:bg-white/[0.07] focus:ring-2 focus:ring-brand-yellow';
@endphp

<div {{ $attributes->merge(['class' => 'glass-panel relative rounded-3xl p-6 sm:p-8']) }}>
    @if ($ready)
        {{-- Setelah lolos validasi: langkah terakhir mengirim pesan --}}
        <x-form-success :title="'Terima kasih, '.$ready['name'].'!'" :message="$ready['message'] ?? null" :reset-url="url()->current().'#kontak'" reset-label="Tulis pesan lain">
            Pesanmu sudah tersusun. Langkah terakhir: kirim lewat WhatsApp atau email supaya langsung sampai ke saya.
            <x-slot:actions>
                <a href="{{ $ready['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn-primary">
                    <x-icon name="whatsapp" class="size-5" /> Kirim lewat WhatsApp
                </a>
                <a href="{{ $ready['email_url'] }}" class="btn-ghost">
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
            <p id="contact-form-hint" class="text-sm text-neutral-400">Kolom bertanda <span class="text-brand-yellow">*</span> wajib diisi.</p>

            <x-form-alert :fields="[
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
                        <label for="contact-{{ $field }}" class="mb-1.5 block text-sm font-semibold text-white">
                            {{ $label }} @if ($required)<span class="text-brand-yellow" aria-hidden="true">*</span>@endif
                        </label>
                        <input id="contact-{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
                               placeholder="{{ $placeholder }}" value="{{ $old[$field] }}" maxlength="{{ $limits[$field] }}"
                               @if ($required) required aria-required="true" @endif
                               x-model="fields.{{ $field }}" @blur="validate('{{ $field }}')" @input="revalidate('{{ $field }}')"
                               :aria-invalid="errors.{{ $field }} ? 'true' : 'false'"
                               aria-describedby="contact-{{ $field }}-error"
                               class="{{ $input }}" :class="errors.{{ $field }} && 'ring-2! ring-brand-red!'">
                        <p id="contact-{{ $field }}-error" class="mt-1.5 text-sm text-red-300" x-text="errors.{{ $field }} || ''" aria-live="polite">{{ $fieldErrors[$field] ?? '' }}</p>
                    </div>
                @endforeach

                <div class="sm:col-span-2">
                    <label for="contact-phone" class="mb-1.5 block text-sm font-semibold text-white">
                        No. WhatsApp <span class="font-normal text-neutral-400">(opsional)</span>
                    </label>
                    <input id="contact-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel"
                           placeholder="0812 3456 7890" value="{{ $old['phone'] }}" maxlength="{{ $limits['phone'] }}"
                           x-model="fields.phone" @blur="validate('phone')" @input="revalidate('phone')"
                           :aria-invalid="errors.phone ? 'true' : 'false'" aria-describedby="contact-phone-error"
                           class="{{ $input }}" :class="errors.phone && 'ring-2! ring-brand-red!'">
                    <p id="contact-phone-error" class="mt-1.5 text-sm text-red-300" x-text="errors.phone || ''" aria-live="polite">{{ $fieldErrors['phone'] ?? '' }}</p>
                </div>

            </div>

            {{-- PILIHAN LAYANAN: tombol radio asli (bisa dengan keyboard & tanpa JS), tampil sebagai kartu ikon --}}
            <fieldset id="contact-service" aria-describedby="contact-service-error">
                <legend class="mb-2 text-sm font-semibold text-white">
                    Layanan yang diminati <span class="font-normal text-neutral-400">(opsional)</span>
                </legend>
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3" data-no-reveal>
                    @foreach ([...$services, ['slug' => '', 'name' => 'Belum tahu', 'icon' => 'chat']] as $service)
                        @php $checked = (string) $old['service'] === $service['slug']; @endphp
                        <label class="relative cursor-pointer">
                            <input type="radio" name="service" value="{{ $service['slug'] }}" class="peer sr-only"
                                   x-model="fields.service" @checked($checked)>
                            <span @class([
                                      'flex h-full items-center gap-2.5 rounded-2xl px-3 py-2.5 text-sm font-semibold ring-1 transition duration-300',
                                      'hover:bg-white/[0.04] hover:ring-brand-yellow/50 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-yellow',
                                      'peer-checked:bg-white/10 peer-checked:text-white peer-checked:ring-brand-yellow/70',
                                      'text-neutral-300 ring-ink-line',
                                  ])>
                                <span @class([
                                          'grid size-8 shrink-0 place-items-center rounded-xl transition duration-300',
                                          'bg-gradient-to-br from-brand-red to-brand-yellow text-ink' => $checked,
                                          'bg-white/[0.06] text-neutral-300' => ! $checked,
                                      ])
                                      :class="{
                                          'bg-gradient-to-br from-brand-red to-brand-yellow text-ink': fields.service === @js($service['slug']),
                                          'bg-white/[0.06] text-neutral-300': fields.service !== @js($service['slug']),
                                      }">
                                    <x-icon :name="$service['icon'] ?? 'pen'" class="size-4" />
                                </span>
                                <span class="leading-tight">{{ $service['name'] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <p id="contact-service-error" class="mt-1.5 text-sm text-red-300" x-text="errors.service || ''" aria-live="polite">{{ $fieldErrors['service'] ?? '' }}</p>
            </fieldset>

            <div>
                <div class="mb-1.5 flex items-baseline justify-between gap-3">
                    <label for="contact-message" class="text-sm font-semibold text-white">Pesan <span class="text-brand-yellow" aria-hidden="true">*</span></label>
                    <span class="text-xs text-neutral-400" aria-hidden="true">
                        <span x-text="messageLength">{{ mb_strlen((string) $old['message']) }}</span>/{{ $limits['message_max'] }}
                    </span>
                </div>
                <textarea id="contact-message" name="message" rows="5" required aria-required="true" maxlength="{{ $limits['message_max'] }}"
                          placeholder="{{ $placeholders[$old['service'] ?? ''] ?? $placeholders[''] }}"
                          :placeholder="(@js($placeholders))[fields.service] ?? @js($placeholders[''])"
                          x-model="fields.message" @blur="validate('message')" @input="revalidate('message')"
                          :aria-invalid="errors.message ? 'true' : 'false'" aria-describedby="contact-message-error"
                          class="{{ $input }} resize-y" :class="errors.message && 'ring-2! ring-brand-red!'">{{ $old['message'] }}</textarea>
                <p id="contact-message-error" class="mt-1.5 text-sm text-red-300" x-text="errors.message || ''" aria-live="polite">{{ $fieldErrors['message'] ?? '' }}</p>
            </div>

            <x-privacy-note />

            <button type="submit" class="btn-primary w-full" :disabled="sending" :class="sending && 'opacity-70'">
                <x-icon name="arrow-right" class="size-5" x-show="!sending" />
                <span x-text="sending ? 'Memeriksa…' : 'Kirim pesan'">Kirim pesan</span>
            </button>
        </form>
    @endif
</div>
