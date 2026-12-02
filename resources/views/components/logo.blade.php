@props(['size' => 40, 'fluid' => false, 'variant' => 'mark', 'eager' => false])
{{--
    Logo resmi ASD Production (sumber: folder "LOGO DAN PILOSOPI", versi latar transparan).
      variant="mark" → lingkaran ASD saja (public/images/brand/logo.webp + logo@2x.webp; PNG asli tetap disimpan)
      variant="full" → lingkaran ASD + tulisan "ASD PRODUCTION" (public/images/brand/logo-full.webp)
    size  = ukuran tetap (px, sisi terpanjang); fluid = true agar mengikuti lebar wadah.
    eager = true untuk logo di layar pertama (tidak di-lazy-load).
--}}
@php
    $isFull = $variant === 'full';
    // Rasio logo-full 1200×1054; logo mark persegi.
    [$w, $h] = $isFull ? [$size, (int) round($size * 1054 / 1200)] : [$size, $size];
    $classes = $fluid ? 'block h-auto w-full' : 'shrink-0';
@endphp

@if ($isFull)
    <img src="{{ asset('images/brand/logo-full.webp') }}"
         alt="Logo ASD Production" decoding="async" @unless ($eager) loading="lazy" @endunless
         width="{{ $fluid ? 1200 : $w }}" height="{{ $fluid ? 1054 : $h }}"
         {{ $attributes->merge(['class' => $classes.' object-contain']) }}>
@else
    @php
        $one = asset('images/brand/logo.webp');
        $two = asset('images/brand/logo@2x.webp');
    @endphp
    <img src="{{ $one }}"
         @if ($fluid)
             srcset="{{ $one }} 512w, {{ $two }} 1024w" sizes="(min-width: 768px) 320px, 60vw"
         @else
             srcset="{{ $one }} 1x, {{ $two }} 2x"
         @endif
         alt="Logo ASD Production" decoding="async" @if ($fluid && ! $eager) loading="lazy" @endif
         width="{{ $fluid ? 512 : $w }}" height="{{ $fluid ? 512 : $h }}"
         {{ $attributes->merge(['class' => $classes.' object-contain']) }}>
@endif
