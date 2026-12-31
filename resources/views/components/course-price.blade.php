@props(['price', 'size' => 'md', 'caption' => false])
{{--
    Penanda biaya kelas, satu bentuk di semua tempat (kolom price di PRD boleh kosong):
      angka > 0 → "Rp150.000 / bulan"   ·   0 → lencana "Gratis"   ·   null → "Biaya ditanyakan ke admin"
    size = sm | md | lg; caption = tampilkan label kecil "Biaya per bulan" di atasnya.
--}}
@php
    $amount = $price === null ? null : (int) $price;
    $number = ['md' => 'text-lg', 'lg' => 'text-4xl'][$size] ?? 'text-lg';
@endphp
<span {{ $attributes->merge(['class' => 'inline-block']) }}>
    @if ($caption)
        <span class="block text-base text-asd-muted">Biaya per bulan</span>
    @endif
    @if ($amount === null)
        <span class="mt-0.5 inline-flex items-center gap-1.5 text-base font-semibold">
            <x-icon name="chat" class="size-4 text-asd-red" /> Biaya ditanyakan ke admin
        </span>
    @elseif ($amount === 0)
        <span class="mt-0.5 inline-flex items-center rounded-[2px] bg-asd-yellow px-3 py-0.5 text-base font-semibold text-asd-ink">Gratis</span>
    @else
        <span class="leading-none font-semibold tracking-tight whitespace-nowrap {{ $number }}">{{ \App\Support\MockCourses::rupiah($amount) }}</span>
        <span class="text-base font-normal whitespace-nowrap text-asd-muted">/ bulan</span>
    @endif
</span>
