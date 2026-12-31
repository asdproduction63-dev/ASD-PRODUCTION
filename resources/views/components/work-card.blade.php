@props(['work', 'badge' => null, 'showService' => false])
{{-- Kartu karya di latar terang (DESIGN.md bagian 6). $work dari App\Support\WorkHighlights.
     showService = tulis layanan dan pemiliknya; bawaan: pemilik saja, atau layanan bila tidak ada pemilik. --}}
<article {{ $attributes->merge(['class' => 'flex flex-col']) }}>
    {{-- Tautan gambar dilewati keyboard dan pembaca layar: tujuannya sama dengan judul di bawahnya --}}
    <a href="{{ $work['url'] }}" tabindex="-1" aria-hidden="true" class="block">
        <x-protected-image class="aspect-[4/3] rounded-[4px] border border-asd-line [&_img]:object-left-top"
            :src="$work['cover_image_path']" :alt="$work['alt']" :hue="$work['hue']" />
    </a>
    <p class="pt-4 text-base font-semibold text-asd-red-dark">
        @if ($showService)
            {{ $work['service_name'] }}@if ($work['owner'])<span class="font-normal text-asd-muted"> · {{ $work['owner'] }}</span>@endif
        @else
            {{ $work['owner'] ?? $work['service_name'] }}
        @endif
        @if ($badge)
            <span class="ml-2 rounded-[2px] bg-asd-ink px-2 py-0.5 text-sm text-white">{{ $badge }}</span>
        @endif
    </p>
    <h3 class="asd-heading-card pt-1"><a href="{{ $work['url'] }}" class="underline-offset-4 hover:text-asd-red-dark hover:underline">{{ $work['title'] }}</a></h3>
    <p class="pt-1.5 text-[17px] leading-[1.55] text-asd-muted">{{ $work['summary'] }}</p>
    @if ($work['notice'])
        <p class="pt-1.5 text-[15px] text-asd-muted">{{ $work['notice'] }}</p>
    @endif
</article>
