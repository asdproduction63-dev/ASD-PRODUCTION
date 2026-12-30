@php($name = $policy['title'].' '.$policy['accent'])
<x-layouts.app :title="$name.' | ASD Production'" :description="$policy['description']">
    <article lang="{{ $locale }}">
        <header class="border-b border-ink-line">
            <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 md:py-16">
                <x-breadcrumb :items="[['label' => $name]]" lang="id" />
                <h1 class="mt-4 text-5xl leading-none sm:text-7xl">{{ $policy['title'] }} <span class="text-gradient">{{ $policy['accent'] }}</span></h1>
                <p class="mt-5 max-w-2xl text-lg text-neutral-300">{{ $policy['intro'] }}</p>
                <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-1 text-sm">
                    <p class="text-neutral-400">{{ $policy['updated_label'] }}: <time datetime="{{ $updatedAt->toDateString() }}">{{ $updatedAt->isoFormat('D MMMM YYYY') }}</time></p>
                    @if ($locale === 'en')
                        <a href="{{ route('privacy.id') }}" hreflang="id" lang="id" class="inline-flex min-h-11 items-center font-semibold text-brand-yellow underline underline-offset-4 hover:text-white">Baca dalam bahasa Indonesia</a>
                    @else
                        <a href="{{ route('privacy.en') }}" hreflang="en" lang="en" class="inline-flex min-h-11 items-center font-semibold text-brand-yellow underline underline-offset-4 hover:text-white">Read in English</a>
                    @endif
                </div>
            </div>
        </header>

        <div class="mx-auto grid max-w-6xl items-start gap-10 px-4 py-12 sm:px-6 md:py-16 lg:grid-cols-[15rem_1fr] lg:gap-16">
            <nav aria-label="{{ $policy['toc_label'] }}" class="lg:sticky lg:top-24">
                <p class="font-semibold text-white">{{ $policy['toc_label'] }}</p>
                <ul class="mt-2 text-sm">
                    @foreach ($policy['sections'] as $section)
                        <li><a href="#{{ $section['id'] }}" class="inline-flex min-h-11 items-center text-neutral-400 underline-offset-4 hover:text-brand-yellow hover:underline lg:min-h-9">{{ $section['title'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="max-w-2xl space-y-12">
                @foreach ($policy['sections'] as $section)
                    <section id="{{ $section['id'] }}" class="scroll-mt-24" aria-labelledby="{{ $section['id'] }}-title">
                        <h2 id="{{ $section['id'] }}-title" class="text-3xl leading-none sm:text-4xl">{{ $section['title'] }}</h2>
                        @foreach ($section['paragraphs'] ?? [] as $paragraph)
                            <p class="mt-4 leading-relaxed text-neutral-300">{{ $paragraph }}</p>
                        @endforeach
                        @isset($section['items'])
                            <ul class="mt-4 list-disc space-y-3 pl-5 leading-relaxed text-neutral-300 marker:text-brand-yellow">
                                @foreach ($section['items'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        @endisset
                        @if ($section['contact'] ?? false)
                            <ul class="mt-4" aria-label="{{ $policy['contact_label'] }}">
                                <li><a href="{{ $emailUrl }}" class="inline-flex min-h-11 items-center gap-2 font-semibold text-white underline underline-offset-4 hover:text-brand-yellow"><x-icon name="mail" class="size-5 shrink-0" /> {{ $brand['email'] }}</a></li>
                                <li><a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-2 font-semibold text-white underline underline-offset-4 hover:text-brand-yellow"><x-icon name="whatsapp" class="size-5 shrink-0" /> {{ $brand['whatsapp_display'] }}</a></li>
                            </ul>
                        @endif
                    </section>
                @endforeach
            </div>
        </div>
    </article>
</x-layouts.app>
