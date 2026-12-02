@props(['service', 'number'])
{{--
    Kartu pilar layanan (versi besar untuk halaman /layanan).
    $service: data kartu layanan + 'tags', 'projects_count', 'url'.
--}}
<article {{ $attributes->merge(['class' => 'group relative flex h-full flex-col overflow-hidden rounded-3xl border border-ink-line bg-ink-soft p-6 transition duration-300 hover:-translate-y-1 hover:border-brand-red/70 hover:shadow-[0_20px_50px_-25px_rgba(231,0,0,0.55)] focus-within:border-brand-yellow sm:p-8']) }}>
    {{-- Nomor pilar besar sebagai latar --}}
    <span class="pointer-events-none absolute -top-4 right-4 select-none font-display text-[8rem] leading-none text-white/[0.04] transition group-hover:text-brand-yellow/10 sm:text-[10rem]" aria-hidden="true">
        {{ str_pad($number, 2, '0', STR_PAD_LEFT) }}
    </span>

    <div class="relative flex items-center gap-4">
        <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-brand-red to-brand-yellow text-ink">
            @if (! empty($service['icon_url']))
                <img src="{{ $service['icon_url'] }}" alt="" class="size-8 object-contain" loading="lazy">
            @else
                <x-icon :name="$service['icon']" class="size-7" />
            @endif
        </div>
        <div>
            <p class="text-xs font-semibold tracking-[0.2em] text-brand-yellow uppercase">Pilar {{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</p>
            <h2 class="text-4xl leading-none sm:text-5xl">{{ $service['name'] }}</h2>
        </div>
    </div>

    @if (! empty($service['tags']))
        <ul class="relative mt-5 flex flex-wrap gap-2" aria-label="Ciri layanan">
            @foreach ($service['tags'] as $tag)
                <li class="rounded-full border border-brand-yellow/40 px-3 py-1 text-xs font-semibold text-brand-yellow">{{ $tag }}</li>
            @endforeach
        </ul>
    @endif

    <p class="relative mt-5 text-neutral-300">{{ $service['short_description'] }}</p>

    @if (! empty($service['highlights']))
        <ul class="relative mt-5 space-y-2 text-sm text-neutral-300">
            @foreach ($service['highlights'] as $point)
                <li class="flex items-center gap-3">
                    <span class="size-1.5 shrink-0 rounded-full bg-gradient-to-br from-brand-red to-brand-yellow" aria-hidden="true"></span>
                    {{ $point }}
                </li>
            @endforeach
        </ul>
    @endif

    <div class="mt-auto pt-8"></div>
    <div class="relative flex items-center justify-between gap-4 border-t border-ink-line pt-5">
        @if (($service['projects_count'] ?? 0) > 0)
            {{-- z-10: berada di atas tautan utama yang menutupi seluruh kartu --}}
            <a href="{{ $service['url'] }}#karya-layanan" class="relative z-10 text-sm text-neutral-400 underline-offset-4 hover:text-white hover:underline">
                Lihat <strong class="font-semibold text-white">{{ $service['projects_count'] }}</strong> karya
            </a>
        @else
            <span class="text-sm text-neutral-400">Karya segera hadir</span>
        @endif
        {{-- after:inset-0 membuat seluruh kartu bisa diklik --}}
        <a href="{{ $service['url'] }}"
           class="inline-flex items-center gap-1 text-sm font-semibold text-brand-yellow transition-all group-hover:gap-2 after:absolute after:inset-0 after:rounded-3xl focus-visible:outline-none">
            Lihat layanan <span class="sr-only">{{ $service['name'] }}</span> <x-icon name="arrow-right" class="size-4" />
        </a>
    </div>
</article>
