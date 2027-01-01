@props(['crumbs', 'heading', 'lead', 'image' => null, 'notice' => null, 'learn' => false, 'crumbsLang' => null])
{{-- Pembuka halaman dalam (DESIGN.md bagian 6). image = gambar latar; notice = keterangan wajib gambar contoh;
     learn = latar kuning Belajar Yuk!!; crumbsLang = bahasa jejak halaman bila berbeda dari isinya; slot = tombol; below = tautan kecil di bawah tombol; media = gambar di kanan. --}}
<section @class(['relative overflow-hidden', 'bg-asd-yellow text-asd-ink' => $learn, 'bg-asd-ink text-white' => ! $learn])>
    @if ($image)
        <img src="{{ asset($image) }}" alt="" width="1200" height="900" decoding="async" class="absolute inset-0 size-full object-cover">
        <div class="absolute inset-0 bg-[linear-gradient(90deg,#121316_30%,rgb(18_19_22/0.55)_100%)] max-md:bg-asd-ink/80" aria-hidden="true"></div>
    @endif
    <div @class(['asd-container relative pt-8', $learn ? 'pb-[72px]' : 'pb-[88px]'])>
        <x-breadcrumb :items="$crumbs" :light="$learn" :lang="$crumbsLang" />
        <div @class(['pt-14', 'grid items-center gap-x-16 gap-y-10 pt-10! lg:grid-cols-2' => isset($media)])>
            <div class="flex flex-col items-start gap-6">
                <h1 class="asd-heading-page max-w-[13em]">{{ $heading }}</h1>
                <p @class(['max-w-[34em] text-xl leading-[1.6]', 'text-asd-on-dark-strong' => ! $learn])>{{ $lead }}</p>
                @if ($slot->isNotEmpty())
                    <div class="flex flex-wrap gap-3">{{ $slot }}</div>
                @endif
                @isset($below)
                    <div class="-mt-2 text-base">{{ $below }}</div>
                @endisset
            </div>
            @isset($media)
                <div data-no-reveal>{{ $media }}</div>
            @endisset
        </div>
    </div>
    @if ($notice)
        <p class="asd-container absolute inset-x-0 bottom-5 text-sm text-asd-on-dark-strong md:text-right">{{ $notice }}</p>
    @endif
</section>
