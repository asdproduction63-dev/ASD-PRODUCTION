@props(['title', 'icon' => 'camera'])
{{-- Tampilan saat data belum ada. Isi slot = keterangan; slot "actions" = tombol (opsional). --}}
<div {{ $attributes->merge(['class' => 'flex flex-col items-start gap-3 rounded-[4px] bg-asd-mist p-[clamp(22px,4vw,48px)] text-asd-ink']) }}>
    <x-icon :name="$icon" class="size-8 text-asd-red" />
    <p class="asd-heading-card">{{ $title }}</p>
    @if ($slot->isNotEmpty())
        <p class="max-w-[38em] text-[17px] leading-[1.6] text-asd-muted">{{ $slot }}</p>
    @endif
    @isset($actions)
        <div class="mt-3 flex flex-wrap gap-3">{{ $actions }}</div>
    @endisset
</div>
