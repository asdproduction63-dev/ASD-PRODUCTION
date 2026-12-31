<x-layouts.app :title="$article['title'].' | Blog ASD Production'" :description="$article['summary']">

    <x-page-opener :crumbs="[['label' => 'Blog', 'href' => route('blog.index')], ['label' => 'Artikel']]"
        :heading="$article['title']"
        :lead="$article['category'].' · '.$article['date_label'].' · Oleh ASD Production'" />

    <article class="bg-white pt-16 pb-[88px] text-asd-ink" data-no-reveal>
        <div class="asd-container">
            <div class="mx-auto max-w-[740px]">
                <p class="text-[23px] leading-[1.6] font-medium">{{ $article['intro'] }}</p>
                @foreach ($article['sections'] as [$heading, $text])
                    <h2 class="pt-11 font-sans text-[30px] leading-[1.2] font-semibold tracking-[-0.025em] text-asd-ink">{{ $heading }}</h2>
                    <p class="pt-3.5 text-[19px] leading-[1.75] text-[#2e3036]">{{ $text }}</p>
                @endforeach

                <div class="mt-14 flex flex-col items-start gap-3.5 rounded-[4px] bg-asd-mist p-[clamp(22px,3vw,32px)]">
                    <h2 class="font-sans text-[26px] leading-[1.25] font-semibold tracking-[-0.02em] text-asd-ink">{{ $article['closing'][0] }}</h2>
                    <p class="text-lg leading-[1.6] text-asd-muted">{{ $article['closing'][1] }}</p>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn-primary"><x-icon name="whatsapp" class="size-5" /> Konsultasi lewat WhatsApp</a>
                </div>
                <x-arrow-link class="mt-8" :href="route('blog.index')">Semua artikel</x-arrow-link>
            </div>
        </div>
    </article>
</x-layouts.app>
