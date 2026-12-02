@props(['size' => 40, 'fluid' => false])
{{--
    Logo ASD Production.
    Bila logo asli versi latar transparan diletakkan di public/images/brand/
    (logo.svg, atau logo.png + opsional logo@2x.png), file itu yang dipakai.
    Kalau belum ada, tampil logo SVG sementara.
    size  = ukuran tetap dalam px; fluid = true agar mengikuti lebar wadah.
--}}
@php
    static $brandLogo;
    $brandLogo ??= match (true) {
        is_file(public_path('images/brand/logo.svg')) => ['src' => asset('images/brand/logo.svg'), 'srcset' => null],
        is_file(public_path('images/brand/logo.png')) => [
            'src' => asset('images/brand/logo.png'),
            'srcset' => is_file(public_path('images/brand/logo@2x.png'))
                ? asset('images/brand/logo.png').' 1x, '.asset('images/brand/logo@2x.png').' 2x'
                : null,
        ],
        default => false,
    };
    $classes = $fluid ? 'block h-auto w-full' : 'shrink-0';
@endphp

@if ($brandLogo)
    <img src="{{ $brandLogo['src'] }}" @if ($brandLogo['srcset']) srcset="{{ $brandLogo['srcset'] }}" @endif
         alt="Logo ASD Production" decoding="async"
         @unless ($fluid) width="{{ $size }}" height="{{ $size }}" @endunless
         {{ $attributes->merge(['class' => $classes.' object-contain']) }}>
@else
    @php($gid = 'asd-grad-'.uniqid())
    <svg {{ $attributes->merge(['class' => $classes]) }}
         @unless ($fluid) width="{{ $size }}" height="{{ $size }}" @endunless
         viewBox="0 0 64 64" role="img" aria-label="Logo ASD Production">
        <defs>
            <linearGradient id="{{ $gid }}" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#E11D2E"/>
                <stop offset="1" stop-color="#FACC15"/>
            </linearGradient>
        </defs>
        <circle cx="32" cy="32" r="29" fill="none" stroke="url(#{{ $gid }})" stroke-width="5"/>
        <text x="32" y="41" text-anchor="middle" font-family="'Bebas Neue', Impact, sans-serif" font-size="24" letter-spacing="1" fill="#fff">ASD</text>
    </svg>
@endif
