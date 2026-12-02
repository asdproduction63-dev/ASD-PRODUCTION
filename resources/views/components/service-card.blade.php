@props(['service', 'href' => '#karya', 'selectsTab' => false, 'cta' => 'Lihat layanan'])
{{--
    Kartu satu layanan. $service mengikuti kolom tabel services + daftar highlights.
    selectsTab = true: klik juga memilih tab layanan ini di bagian Karya Pilihan
    (event Alpine "pilih-layanan"; butuh x-data di elemen induk).
--}}
<article {{ $attributes->merge(['class' => 'group relative flex flex-col rounded-2xl border border-ink-line bg-ink p-6 transition duration-300 hover:-translate-y-1 hover:border-brand-red/70 hover:shadow-[0_20px_50px_-25px_rgba(231,0,0,0.55)] focus-within:border-brand-yellow']) }}>
    <div class="mb-5 grid size-12 place-items-center rounded-xl bg-gradient-to-br from-brand-red to-brand-yellow text-ink">
        @if (! empty($service['icon_url']))
            <img src="{{ $service['icon_url'] }}" alt="" class="size-7 object-contain" loading="lazy">
        @else
            <x-icon :name="$service['icon']" />
        @endif
    </div>

    <h3 class="text-3xl">{{ $service['name'] }}</h3>
    <p class="mt-2 text-sm text-neutral-400">{{ $service['short_description'] }}</p>

    @if (! empty($service['highlights']))
        <ul class="mt-4 space-y-1.5 text-sm text-neutral-300">
            @foreach ($service['highlights'] as $point)
                <li class="flex gap-2"><span class="text-brand-yellow" aria-hidden="true">&bull;</span>{{ $point }}</li>
            @endforeach
        </ul>
    @endif

    {{-- after:inset-0 membuat seluruh kartu bisa diklik lewat satu tautan --}}
    <a href="{{ $href }}"
       @if ($selectsTab) x-on:click="$dispatch('pilih-layanan', @js($service['slug']))" @endif
       class="mt-auto inline-flex items-center gap-1 pt-6 text-sm font-semibold text-brand-yellow transition-all group-hover:gap-2 after:absolute after:inset-0 after:rounded-2xl focus-visible:outline-none">
        {{ $cta }} <span class="sr-only">{{ $service['name'] }}</span> <x-icon name="arrow-right" class="size-4" />
    </a>
</article>
