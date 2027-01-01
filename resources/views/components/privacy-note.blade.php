{{-- Tautan kebijakan privasi di atas tombol kirim formulir (tab baru, supaya isian tidak hilang). --}}
<p {{ $attributes->class('text-[15px] text-asd-muted') }}>
    Cara data ini dipakai dijelaskan di
    <a href="{{ route('privacy.id') }}" target="_blank" class="font-semibold text-asd-ink underline underline-offset-4 hover:text-asd-red-dark">Kebijakan Privasi<span class="sr-only"> (tab baru)</span></a>.
</p>
