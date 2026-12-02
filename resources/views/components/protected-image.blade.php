@props(['src' => null, 'alt', 'hue' => 0, 'width' => 800, 'height' => 600, 'eager' => false])
{{--
    Gambar karya untuk publik.
    - src: path versi publik (thumbnail / watermark) — gambar asli TIDAK pernah dipakai di sini.
    - Lapisan watermark "ASD PRODUCTION" menutupi gambar, sekaligus mencegah klik kanan/seret langsung ke <img>.
    - Tanpa src: tampil gambar placeholder (fase data tiruan).
    Catatan: ini penghalang ringan, bukan proteksi mutlak (lihat PRD). Watermark permanen dibuat di server saat unggah.
--}}
<div {{ $attributes->merge(['class' => 'protected-media relative overflow-hidden bg-ink-soft select-none']) }}
     x-data @contextmenu.prevent @dragstart.prevent>
    @if ($src)
        <img src="{{ asset($src) }}" alt="{{ $alt }}"
             width="{{ $width }}" height="{{ $height }}"
             loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" draggable="false"
             class="size-full object-cover transition duration-500 group-hover:scale-[1.03]">
    @else
        <x-placeholder-art :hue="$hue" :label="$alt" class="size-full transition duration-500 group-hover:scale-[1.03]" />
    @endif
    <div class="watermark-overlay pointer-events-auto absolute inset-0" aria-hidden="true"></div>
</div>
