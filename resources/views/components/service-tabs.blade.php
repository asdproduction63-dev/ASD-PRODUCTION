@props(['services', 'current' => null])
{{--
    Bilah navigasi antar layanan, menempel di bawah header.
    $services: daftar kartu layanan (slug, name, icon, url). $current: slug aktif, null = halaman /layanan.
    Di HP bilah bisa digeser; tab aktif otomatis digulir ke tengah.
--}}
<nav aria-label="Navigasi layanan"
     {{ $attributes->merge(['class' => 'sticky top-16 z-30 lg:top-0 border-b border-ink-line bg-ink/90 backdrop-blur']) }}>
    <div class="relative mx-auto max-w-6xl">
        {{-- Bayangan tepi sebagai petunjuk bisa digeser (HP) --}}
        <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-6 bg-gradient-to-r from-ink to-transparent sm:hidden" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-6 bg-gradient-to-l from-ink to-transparent sm:hidden" aria-hidden="true"></div>

        <ul class="flex gap-2 overflow-x-auto px-4 py-3 [scrollbar-width:none] sm:px-6 [&::-webkit-scrollbar]:hidden"
            x-data x-init="const a = $el.querySelector('[aria-current=page]'); if (a) $el.scrollLeft = a.parentElement.offsetLeft - ($el.clientWidth - a.offsetWidth) / 2">
            <li class="shrink-0">
                <a href="{{ route('services.index') }}" @if ($current === null) aria-current="page" @endif
                   @class([
                       'inline-flex h-10 items-center gap-2 rounded-full border px-4 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-yellow',
                       'border-transparent bg-gradient-to-r from-brand-red to-brand-yellow text-ink' => $current === null,
                       'border-ink-line text-neutral-300 hover:border-neutral-500 hover:text-white' => $current !== null,
                   ])>
                    Semua
                </a>
            </li>
            @foreach ($services as $item)
                @php($active = $current === $item['slug'])
                <li class="shrink-0">
                    <a href="{{ $item['url'] }}" @if ($active) aria-current="page" @endif
                       @class([
                           'inline-flex h-10 items-center gap-2 rounded-full border px-4 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-yellow',
                           'border-transparent bg-gradient-to-r from-brand-red to-brand-yellow text-ink' => $active,
                           'border-ink-line text-neutral-300 hover:border-neutral-500 hover:text-white' => ! $active,
                       ])>
                        <x-icon :name="$item['icon']" class="size-4" />
                        {{ $item['name'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</nav>
