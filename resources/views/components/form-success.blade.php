@props(['title', 'resetUrl' => null, 'resetLabel' => 'Isi formulir lagi', 'message' => null])
{{--
    Konfirmasi setelah formulir lolos validasi. Panel menerima fokus saat tampil, sehingga pembaca
    layar langsung mengumumkannya dan pengguna keyboard berada di tombol langkah berikutnya.
    message = isi pesan WhatsApp yang akan dikirim; bila ada, ditampilkan sebagai pratinjau + tombol salin
    (cadangan bila WhatsApp tidak terbuka di perangkat pengunjung).
--}}
<div class="text-center outline-none" role="status" tabindex="-1" x-data x-init="$nextTick(() => $el.focus({ preventScroll: true }))">
    <span class="mx-auto grid size-14 place-items-center rounded-full bg-gradient-to-br from-brand-red to-brand-yellow text-ink">
        <x-icon name="check" class="size-7" stroke-width="2.4" />
    </span>
    <h3 class="mt-5 text-4xl leading-none">{{ $title }}</h3>
    <p class="mx-auto mt-3 max-w-md text-neutral-300">{{ $slot }}</p>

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
                <p class="text-xs font-semibold tracking-[0.2em] text-neutral-400 uppercase">Pesan yang akan dikirim</p>
                <button type="button" @click="copy()"
                        class="inline-flex min-h-9 items-center gap-1.5 rounded-full px-3 text-xs font-semibold text-neutral-200 ring-1 ring-white/15 transition hover:text-brand-yellow hover:ring-brand-yellow/60">
                    <x-icon name="check" class="size-3.5" x-show="state === 'copied'" x-cloak />
                    <span x-text="state === 'copied' ? 'Tersalin' : (state === 'failed' ? 'Salin manual' : 'Salin pesan')">Salin pesan</span>
                </button>
            </div>
            <pre x-ref="message" class="mt-2 max-h-56 overflow-auto rounded-2xl bg-black/50 p-4 font-sans text-sm leading-relaxed whitespace-pre-wrap text-neutral-200 ring-1 ring-white/10">{{ $message }}</pre>
            <p class="sr-only" aria-live="polite" x-text="state === 'copied' ? 'Pesan disalin' : (state === 'failed' ? 'Gagal menyalin, salin pesan secara manual' : '')"></p>
            <p class="mt-2 text-xs text-neutral-400">WhatsApp tidak terbuka? Salin pesan ini lalu kirim ke {{ \App\Support\MockData::phoneDisplay(\App\Support\MockData::WHATSAPP) }}.</p>
        </div>
    @endif

    @isset($actions)
        <div class="mt-6 flex flex-col gap-3">{{ $actions }}</div>
    @endisset
    @if ($resetUrl)
        <a href="{{ $resetUrl }}" class="mt-5 inline-block text-sm font-semibold text-neutral-400 underline-offset-4 hover:text-brand-yellow hover:underline">{{ $resetLabel }}</a>
    @endif
</div>
