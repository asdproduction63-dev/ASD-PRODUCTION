<x-layouts.app
    title="Blog | ASD Production"
    description="Catatan praktis dari ASD Production seputar website, desain, foto, dan belajar.">

    <x-page-opener :crumbs="[['label' => 'Blog']]"
        heading="Catatan praktis untuk usaha, sekolah, dan keluarga"
        lead="Tulisan seputar website, desain, foto, dan belajar." />

    <section id="baru" class="bg-white py-[72px] text-asd-ink">
        <div class="asd-container flex flex-col gap-16">
            @foreach ($articles as $article)
                <article class="grid grid-cols-[repeat(auto-fit,minmax(min(440px,100%),1fr))] items-center gap-x-16 gap-y-8">
                    <a href="{{ $article['url'] }}" tabindex="-1" aria-hidden="true" class="block">
                        <x-protected-image class="aspect-[4/3] rounded-[4px] border border-asd-line [&_img]:object-left-top"
                            :src="$article['image']" :alt="$article['alt']" :width="1200" :height="900" />
                    </a>
                    <div class="flex flex-col items-start gap-3.5">
                        <p class="text-[17px] text-asd-muted"><strong class="font-semibold text-asd-red-dark">{{ $article['category'] }}</strong> · {{ $article['date_label'] }}</p>
                        <h2 class="asd-heading-section"><a href="{{ $article['url'] }}" class="underline-offset-4 hover:text-asd-red-dark hover:underline">{{ $article['title'] }}</a></h2>
                        <p class="text-[19px] leading-[1.6] text-asd-muted">{{ $article['summary'] }}</p>
                        <x-arrow-link :href="$article['url']">Baca artikel<span class="sr-only">: {{ $article['title'] }}</span></x-arrow-link>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    @if (count($upcoming))
        <section id="berikutnya" class="bg-asd-mist py-20 text-asd-ink">
            <div class="asd-container">
                <h2 class="asd-heading-section mb-8">Artikel berikutnya</h2>
                @foreach ($upcoming as $item)
                    <article class="flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-asd-line-strong py-6">
                        <x-protected-image class="aspect-[4/3] w-[170px] shrink-0 rounded-[4px] [&_img]:object-left-top" :src="$item['image']" alt="" />
                        <div class="flex-[3_1_340px]">
                            <h3 class="asd-heading-card">{{ $item['title'] }}</h3>
                            <p class="pt-1.5 text-[17px] leading-[1.55] text-asd-muted">{{ $item['summary'] }}</p>
                            @if ($item['notice'])
                                <p class="pt-1.5 text-[15px] text-asd-muted">{{ $item['notice'] }}</p>
                            @endif
                        </div>
                        <p class="flex-[1_1_150px] text-base leading-[1.6]"><strong class="font-semibold text-asd-red-dark">{{ $item['category'] }}</strong><br><span class="text-asd-muted">Segera terbit</span></p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
