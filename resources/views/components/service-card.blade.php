@props(['service'])
{{-- Kartu layanan di latar terang: Beranda dan "Layanan lain". Butuh slug, name, short_description. --}}
@php($image = \App\Support\ServiceImage::card($service['slug']))
<article {{ $attributes->merge(['class' => 'flex flex-col overflow-hidden rounded-[4px] border border-asd-line bg-white']) }}>
    @if ($image)
        <x-protected-image class="aspect-[4/3]" :src="$image['src']" :alt="$image['alt']" />
    @endif
    <div class="flex grow flex-col gap-2.5 px-[22px] pt-[22px] pb-3.5">
        <h3 class="asd-heading-item">{{ $service['name'] }}</h3>
        <p class="grow text-base leading-[1.55] text-asd-muted">{{ $service['short_description'] }}</p>
        @if ($image['notice'] ?? null)
            <p class="text-sm text-asd-muted">{{ $image['notice'] }}</p>
        @endif
        <x-arrow-link :href="route('services.show', $service['slug'])">Pelajari<span class="sr-only"> {{ $service['name'] }}</span></x-arrow-link>
    </div>
</article>
