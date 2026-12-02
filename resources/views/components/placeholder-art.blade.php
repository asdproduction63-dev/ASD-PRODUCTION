@props(['hue' => 0, 'label' => ''])
{{-- Gambar tiruan sampai gambar karya (versi watermark/thumbnail) tersedia dari backend. --}}
<div {{ $attributes->merge(['class' => 'relative overflow-hidden bg-ink-soft']) }}
     style="background-image: radial-gradient(circle at 30% 30%, hsl({{ $hue }} 85% 50% / .55), transparent 55%), radial-gradient(circle at 80% 75%, hsl({{ $hue + 40 }} 95% 55% / .45), transparent 50%);"
     role="img" aria-label="{{ $label }}">
</div>
