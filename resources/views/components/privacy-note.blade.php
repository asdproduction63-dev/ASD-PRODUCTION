{{-- Tautan kebijakan privasi di atas tombol kirim formulir (tab baru, supaya isian tidak hilang). --}}
@props(['light' => false])
<p {{ $attributes->class(['text-[15px] text-asd-muted' => $light, 'text-sm text-neutral-400' => ! $light]) }}>
    Cara data ini dipakai dijelaskan di
    <a href="{{ route('privacy.id') }}" target="_blank" @class(['font-semibold underline underline-offset-4', 'text-asd-ink hover:text-asd-red-dark' => $light, 'text-neutral-200 hover:text-brand-yellow' => ! $light])>Kebijakan Privasi<span class="sr-only"> (tab baru)</span></a>.
</p>
