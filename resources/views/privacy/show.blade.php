@php($name = $policy['title'].' '.$policy['accent'])
@php($link = 'inline-flex min-h-11 items-center gap-2 font-semibold underline underline-offset-4')
<x-layouts.app :title="$name.' | ASD Production'" :description="$policy['description']">
    <article lang="{{ $locale }}">
        <x-page-opener :crumbs="[['label' => $name]]" crumbs-lang="id" :heading="$name" :lead="$policy['intro']">
            <x-slot:below>
                <div class="flex flex-wrap items-center gap-x-6 text-asd-on-dark">
                    <p>{{ $policy['updated_label'] }}: <time datetime="{{ $updatedAt->toDateString() }}">{{ $updatedAt->isoFormat('D MMMM YYYY') }}</time></p>
                    @if ($locale === 'en')
                        <a href="{{ route('privacy.id') }}" hreflang="id" lang="id" class="{{ $link }} text-white">Baca dalam bahasa Indonesia</a>
                    @else
                        <a href="{{ route('privacy.en') }}" hreflang="en" lang="en" class="{{ $link }} text-white">Read in English</a>
                    @endif
                </div>
            </x-slot:below>
        </x-page-opener>

        <div class="bg-white text-asd-ink">
            <div class="asd-container grid items-start gap-x-16 gap-y-12 py-16 lg:grid-cols-[17rem_1fr]">
                <nav aria-label="{{ $policy['toc_label'] }}" class="lg:sticky lg:top-24">
                    <p class="text-lg font-semibold">{{ $policy['toc_label'] }}</p>
                    <ul class="mt-2 text-base">
                        @foreach ($policy['sections'] as $section)
                            <li><a href="#{{ $section['id'] }}" class="inline-flex min-h-11 items-center text-asd-muted underline-offset-4 hover:text-asd-red-dark hover:underline">{{ $section['title'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="max-w-[740px] space-y-12">
                    @foreach ($policy['sections'] as $section)
                        <section id="{{ $section['id'] }}" class="scroll-mt-24" aria-labelledby="{{ $section['id'] }}-title">
                            <h2 id="{{ $section['id'] }}-title" class="text-[30px] leading-[1.2] font-semibold tracking-[-0.025em]">{{ $section['title'] }}</h2>
                            @foreach ($section['paragraphs'] ?? [] as $paragraph)
                                <p class="mt-4 text-lg leading-[1.7] text-asd-muted">{{ $paragraph }}</p>
                            @endforeach
                            @isset($section['items'])
                                <ul class="mt-4 list-disc space-y-3 pl-5 text-lg leading-[1.7] text-asd-muted marker:text-asd-red">
                                    @foreach ($section['items'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            @endisset
                            @if ($section['contact'] ?? false)
                                <ul class="mt-4 text-lg" aria-label="{{ $policy['contact_label'] }}">
                                    <li><a href="{{ $emailUrl }}" class="{{ $link }} hover:text-asd-red-dark"><x-icon name="mail" class="size-5 shrink-0" /> {{ $brand['email'] }}</a></li>
                                    <li><a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="{{ $link }} hover:text-asd-red-dark"><x-icon name="whatsapp" class="size-5 shrink-0" /> {{ $brand['whatsapp_display'] }}</a></li>
                                </ul>
                            @endif
                        </section>
                    @endforeach
                </div>
            </div>
        </div>
    </article>
</x-layouts.app>
