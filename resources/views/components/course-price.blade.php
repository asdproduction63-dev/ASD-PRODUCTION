@props(['price', 'size' => 'md', 'caption' => false])
{{--
    Penanda biaya kelas, satu bentuk di semua tempat (kolom price di PRD boleh kosong):
      angka > 0 → "Rp150.000 / bulan"   ·   0 → lencana "Gratis"   ·   null → "Biaya ditanyakan ke admin"
    size = sm | md | lg; caption = tampilkan label kecil "Biaya per bulan" di atasnya.
--}}
@php
    $amount = $price === null ? null : (int) $price;
    $number = ['sm' => 'text-lg', 'md' => 'text-2xl', 'lg' => 'text-4xl'][$size] ?? 'text-2xl';
@endphp
<span {{ $attributes->merge(['class' => 'inline-block']) }}>
    @if ($caption)
        <span class="block text-xs text-neutral-400">Biaya per bulan</span>
    @endif
    @if ($amount === null)
        <span class="mt-0.5 inline-flex items-center gap-1.5 text-sm font-semibold text-neutral-300">
            <x-icon name="chat" class="size-4 text-brand-yellow" /> Biaya ditanyakan ke admin
        </span>
    @elseif ($amount === 0)
        <span class="mt-0.5 inline-flex items-center rounded-full bg-brand-yellow px-3 py-0.5 text-sm font-bold text-ink">Gratis</span>
    @else
        <span class="leading-none font-bold tracking-tight whitespace-nowrap text-white {{ $number }}">{{ \App\Support\MockCourses::rupiah($amount) }}</span>
        <span class="text-xs font-normal whitespace-nowrap text-neutral-400">/ bulan</span>
    @endif
</span>
