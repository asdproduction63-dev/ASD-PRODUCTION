@props(['crumbs', 'heading', 'lead', 'image' => null, 'notice' => null])
{{-- Pembuka halaman dalam (DESIGN.md bagian 6). image = gambar latar; notice = keterangan wajib gambar contoh. --}}
<section class="relative overflow-hidden bg-asd-ink text-white">
    @if ($image)
        <img src="{{ asset($image) }}" alt="" width="1200" height="900" decoding="async" class="absolute inset-0 size-full object-cover">
        <div class="absolute inset-0 bg-[linear-gradient(90deg,#121316_30%,rgb(18_19_22/0.55)_100%)] max-md:bg-asd-ink/80" aria-hidden="true"></div>
    @endif
    <div class="asd-container relative flex flex-col gap-6 pt-8 pb-[88px]">
        <x-breadcrumb class="text-[15px]" :items="$crumbs" />
        <h1 class="asd-heading-page max-w-[13em] pt-8">{{ $heading }}</h1>
        <p class="max-w-[34em] text-xl leading-[1.6] text-asd-on-dark-strong">{{ $lead }}</p>
    </div>
    @if ($notice)
        <p class="asd-container absolute inset-x-0 bottom-5 text-sm text-asd-on-dark-strong md:text-right">{{ $notice }}</p>
    @endif
</section>
