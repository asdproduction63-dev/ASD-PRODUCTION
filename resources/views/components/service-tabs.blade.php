@props(['services', 'current' => null])
{{--
    Bilah navigasi antar layanan, menempel di bawah header.
    $services: daftar kartu layanan (slug, name, url). $current: slug aktif, null = halaman /layanan.
    Di HP bilah bisa digeser; tab aktif otomatis digulir ke tengah.
--}}
@php($tab = 'inline-flex h-[52px] items-center border-b-2 text-base font-medium transition-colors focus-visible:-outline-offset-3')
<nav aria-label="Navigasi layanan" {{ $attributes->merge(['class' => 'sticky top-14 z-30 border-b border-asd-line bg-white text-asd-ink']) }}>
    <ul class="asd-container flex gap-7 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
        x-data x-init="const a = $el.querySelector('[aria-current=page]'); if (a) $el.scrollLeft = a.parentElement.offsetLeft - ($el.clientWidth - a.offsetWidth) / 2">
        <li class="shrink-0">
            <a href="{{ route('services.index') }}" @if ($current === null) aria-current="page" @endif
               @class([$tab, 'border-asd-red' => $current === null, 'border-transparent hover:text-asd-red-dark' => $current !== null])>Semua layanan</a>
        </li>
        @foreach ($services as $item)
            @php($active = $current === $item['slug'])
            <li class="shrink-0">
                <a href="{{ $item['url'] }}" @if ($active) aria-current="page" @endif
                   @class([$tab, 'border-asd-red' => $active, 'border-transparent hover:text-asd-red-dark' => ! $active])>{{ $item['name'] }}</a>
            </li>
        @endforeach
    </ul>
</nav>
