{{-- Tautan kebijakan privasi di atas tombol kirim formulir (tab baru, supaya isian tidak hilang). --}}
<p {{ $attributes->merge(['class' => 'text-sm text-neutral-400']) }}>
    Cara data ini dipakai dijelaskan di
    <a href="{{ route('privacy.id') }}" target="_blank" class="font-semibold text-neutral-200 underline underline-offset-4 hover:text-brand-yellow">Kebijakan Privasi<span class="sr-only"> (tab baru)</span></a>.
</p>
