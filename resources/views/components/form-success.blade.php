@props(['title', 'resetUrl' => null, 'resetLabel' => 'Isi formulir lagi', 'message' => null, 'light' => false])
{{--
    Konfirmasi setelah formulir lolos validasi. Panel menerima fokus saat tampil, sehingga pembaca
    layar langsung mengumumkannya dan pengguna keyboard berada di tombol langkah berikutnya.
    message = isi pesan WhatsApp yang akan dikirim; bila ada, ditampilkan sebagai pratinjau + tombol salin
    (cadangan bila WhatsApp tidak terbuka di perangkat pengunjung).
--}}
<div @class(['outline-none', 'text-center' => ! $light]) role="status" tabindex="-1" x-data x-init="$nextTick(() => $el.focus({ preventScroll: true }))">
    <span @class(['grid size-14 place-items-center', 'rounded-[2px] bg-asd-red text-white' => $light, 'mx-auto rounded-full bg-gradient-to-br from-brand-red to-brand-yellow text-ink' => ! $light])>
        <x-icon name="check" class="size-7" stroke-width="2.4" />
    </span>
    <h3 @class(['mt-5', 'asd-heading-card' => $light, 'text-4xl leading-none' => ! $light])>{{ $title }}</h3>
    <p @class(['mt-3', 'text-[17px] leading-[1.6] text-asd-muted' => $light, 'mx-auto max-w-md text-neutral-300' => ! $light])>{{ $slot }}</p>

    @if ($message)
        <div class="mt-6 text-left" x-data="{
                state: 'idle',
                copy() {
                    const done = (s) => { this.state = s; setTimeout(() => this.state = 'idle', 2500) };
                    if (! navigator.clipboard) return done('failed');
                    navigator.clipboard.writeText($refs.message.textContent).then(() => done('copied'), () => done('failed'));
                },
             }">
            <div class="flex items-center justify-between gap-3">
                <p @class(['font-semibold', 'text-base' => $light, 'text-xs tracking-[0.2em] text-neutral-400 uppercase' => ! $light])>Pesan yang akan dikirim</p>
                <button type="button" @click="copy()"
                        @class(['inline-flex items-center gap-1.5 px-3 font-semibold ring-1 transition', 'min-h-11 shrink-0 rounded-[2px] text-base ring-asd-field hover:ring-asd-ink' => $light, 'min-h-9 rounded-full text-xs text-neutral-200 ring-white/15 hover:text-brand-yellow hover:ring-brand-yellow/60' => ! $light])>
                    <x-icon name="check" class="size-3.5" x-show="state === 'copied'" x-cloak />
                    <span x-text="state === 'copied' ? 'Tersalin' : (state === 'failed' ? 'Salin manual' : 'Salin pesan')">Salin pesan</span>
                </button>
            </div>
            <pre x-ref="message" @class(['mt-2 max-h-56 overflow-auto p-4 font-sans leading-relaxed whitespace-pre-wrap', 'rounded-[2px] bg-asd-mist text-base' => $light, 'rounded-2xl bg-black/50 text-sm text-neutral-200 ring-1 ring-white/10' => ! $light])>{{ $message }}</pre>
            <p class="sr-only" aria-live="polite" x-text="state === 'copied' ? 'Pesan disalin' : (state === 'failed' ? 'Gagal menyalin, salin pesan secara manual' : '')"></p>
            <p @class(['mt-2', 'text-[15px] text-asd-muted' => $light, 'text-xs text-neutral-400' => ! $light])>WhatsApp tidak terbuka? Salin pesan ini lalu kirim ke {{ \App\Support\MockData::phoneDisplay(\App\Support\MockData::WHATSAPP) }}.</p>
        </div>
    @endif

    @isset($actions)
        <div class="mt-6 flex flex-col gap-3">{{ $actions }}</div>
    @endisset
    @if ($resetUrl)
        <a href="{{ $resetUrl }}" @class(['mt-5 font-semibold underline-offset-4 hover:underline', 'inline-flex min-h-11 items-center text-base text-asd-red-dark' => $light, 'inline-block text-sm text-neutral-400 hover:text-brand-yellow' => ! $light])>{{ $resetLabel }}</a>
    @endif
</div>
