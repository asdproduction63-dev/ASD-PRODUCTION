@props(['project', 'serviceName', 'wide' => false])
{{--
    Kartu karya. $project mengikuti kolom tabel projects.
    wide = true: kartu menonjol selebar 2 kolom (md ke atas), tinggi gambar tetap sejajar kartu lain.
    Gambar memakai cover_image_path (versi watermark/thumbnail publik) bila ada;
    selama fase data tiruan, tampil gambar placeholder.
--}}
<article {{ $attributes->merge(['class' => 'group relative overflow-hidden rounded-2xl border border-ink-line bg-ink-soft transition duration-300 hover:-translate-y-1 hover:border-brand-yellow/60 hover:shadow-[0_20px_50px_-25px_rgba(231,0,0,0.55)] focus-within:border-brand-yellow']) }}>
    <div @class(['relative aspect-[4/3]', 'md:aspect-[8/3]' => $wide])>
        @if (! empty($project['is_featured']))
            <span class="absolute top-3 left-3 z-10 rounded-full bg-gradient-to-r from-brand-red to-brand-yellow px-3 py-1 text-xs font-bold text-ink">Pilihan</span>
        @endif
        <x-protected-image class="size-full"
            :src="$project['thumbnail_path'] ?? $project['cover_image_path'] ?? null"
            :alt="$project['alt_text'] ?? ($project['title'].' — karya '.$serviceName.' oleh ASD Production')"
            :hue="$project['hue'] ?? 0" />
    </div>
    <div class="p-5">
        <p class="text-xs font-semibold tracking-widest text-brand-yellow uppercase">
            {{ $serviceName }}@if (! empty($project['year'])) · {{ $project['year'] }}@endif
        </p>
        <h3 class="mt-1 font-sans text-lg font-semibold tracking-normal">
            @if (! empty($project['url']))
                {{-- after:inset-0 membuat seluruh kartu bisa diklik --}}
                <a href="{{ $project['url'] }}" class="after:absolute after:inset-0 after:z-10 after:rounded-2xl hover:text-brand-yellow focus-visible:outline-none">{{ $project['title'] }}</a>
            @else
                {{ $project['title'] }}
            @endif
        </h3>
        @if (! empty($project['client_name']))
            <p class="text-xs text-neutral-400">Klien: {{ $project['client_name'] }}</p>
        @endif
        <p class="mt-2 text-sm text-neutral-400">{{ $project['summary'] }}</p>
    </div>
</article>
