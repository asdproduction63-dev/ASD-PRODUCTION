@props(['title', 'icon' => 'camera'])
{{-- Tampilan saat data belum ada. Isi slot = keterangan; slot "actions" = tombol (opsional). --}}
<div {{ $attributes->merge(['class' => 'flex flex-col items-center rounded-2xl border border-dashed border-ink-line px-6 py-14 text-center']) }}>
    <div class="grid size-14 place-items-center rounded-full border border-ink-line bg-ink-soft text-brand-yellow">
        <x-icon :name="$icon" class="size-6" />
    </div>
    <p class="mt-4 font-display text-3xl tracking-wide text-white">{{ $title }}</p>
    @if ($slot->isNotEmpty())
        <p class="mt-2 max-w-md text-sm text-neutral-400">{{ $slot }}</p>
    @endif
    @isset($actions)
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">{{ $actions }}</div>
    @endisset
</div>
