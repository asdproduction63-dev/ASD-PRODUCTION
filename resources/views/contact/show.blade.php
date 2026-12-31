<x-layouts.app
    :closing="false"
    title="Kontak & Konsultasi | ASD Production"
    description="Hubungi ASD Production lewat WhatsApp, email, atau formulir untuk desain grafis, pembuatan website, fotografi, dan kelas Belajar Yuk!!. Konsultasi awal gratis.">

    {{-- HERO + JALUR KONTAK --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[28rem] rounded-full bg-brand-red/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-40 -left-32 size-[24rem] rounded-full bg-brand-yellow/10 blur-3xl" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-brand-red to-brand-yellow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-6xl px-4 py-14 sm:px-6 md:py-20">
            <x-breadcrumb :items="[['label' => 'Kontak']]" />
            <h1 class="mt-4 text-6xl leading-none sm:text-7xl">Kontak &amp; <span class="text-gradient-flow">Konsultasi</span></h1>
            <p class="mt-5 max-w-2xl text-lg text-neutral-300">Ceritakan kebutuhanmu: desain, website, foto, atau kelas belajar. Konsultasi awal gratis, pilih jalur yang paling nyaman.</p>

            <ul class="mt-10 grid gap-4 md:grid-cols-3">
                <li>
                    <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener"
                       class="group glass-panel relative flex h-full flex-col rounded-3xl p-6 transition duration-300 hover:-translate-y-1">
                        <span class="grid size-12 place-items-center rounded-2xl bg-[#25D366] text-ink"><x-icon name="whatsapp" class="size-6" /></span>
                        <span class="mt-5 text-sm text-neutral-400">Paling cepat</span>
                        <span class="font-display text-3xl leading-none text-white">WhatsApp</span>
                        <span class="mt-2 font-semibold text-white group-hover:text-brand-yellow">{{ $brand['whatsapp_display'] }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ $brand['email_url'] }}"
                       class="group glass-panel relative flex h-full flex-col rounded-3xl p-6 transition duration-300 hover:-translate-y-1">
                        <span class="grid size-12 place-items-center rounded-2xl bg-white/[0.08] text-white ring-1 ring-white/15"><x-icon name="mail" class="size-6" /></span>
                        <span class="mt-5 text-sm text-neutral-400">Untuk detail & lampiran</span>
                        <span class="font-display text-3xl leading-none text-white">Email</span>
                        <span class="mt-2 font-semibold text-white [overflow-wrap:anywhere] group-hover:text-brand-yellow">{!! str_replace('@', '@<wbr>', e($brand['email'])) !!}</span>
                    </a>
                </li>
                <li>
                    <a href="#kontak"
                       class="group glass-panel relative flex h-full flex-col rounded-3xl p-6 transition duration-300 hover:-translate-y-1">
                        <span class="grid size-12 place-items-center rounded-2xl bg-gradient-to-br from-brand-red to-brand-yellow text-ink"><x-icon name="chat" class="size-6" /></span>
                        <span class="mt-5 text-sm text-neutral-400">Pesan tersusun rapi</span>
                        <span class="font-display text-3xl leading-none text-white">Formulir</span>
                        <span class="mt-2 font-semibold text-white group-hover:text-brand-yellow">Isi di bawah ↓</span>
                    </a>
                </li>
            </ul>
        </div>
    </section>

    {{-- ALUR KONSULTASI --}}
    <section class="border-b border-ink-line">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 md:py-16">
            <h2 class="text-4xl leading-none sm:text-5xl">Alur <span class="text-gradient">konsultasi</span></h2>
            <ol class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach ($page['steps'] as $step)
                    <li class="rounded-3xl bg-white/[0.03] p-6 ring-1 ring-ink-line">
                        <span class="grid size-10 place-items-center rounded-full bg-gradient-to-br from-brand-red to-brand-yellow font-display text-xl text-ink">{{ $loop->iteration }}</span>
                        <h3 class="mt-4 font-sans text-lg font-semibold tracking-normal">{{ $step['title'] }}</h3>
                        <p class="mt-1 text-sm text-neutral-400">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- FORMULIR + BELAJAR YUK!! --}}
    <section id="kontak" class="scroll-mt-20 border-b border-ink-line">
        <div class="mx-auto grid max-w-6xl items-start gap-10 px-4 py-14 sm:px-6 md:py-16 lg:grid-cols-[1.4fr_1fr] lg:gap-14">
            <div>
                <h2 class="text-4xl leading-none sm:text-5xl">Kirim <span class="text-gradient">pesan</span></h2>
                <p class="mt-3 text-neutral-300">Pilih layanan yang diminati supaya pesanmu lebih terarah.</p>
                <x-contact-form class="mt-6" :services="$services" :selected="$selectedService" />
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24" aria-label="Belajar Yuk!!">
                <div class="rounded-3xl bg-white/[0.03] p-6 ring-1 ring-ink-line">
                    <p class="text-xs font-semibold tracking-[0.2em] text-brand-yellow uppercase">Belajar Yuk!!</p>
                    <h2 class="mt-2 text-3xl leading-none">Cari kelas?</h2>
                    <p class="mt-2 text-sm text-neutral-400">Untuk kelas, gunakan jalur khusus berikut agar datanya langsung lengkap.</p>
                    <div class="mt-5 flex flex-col gap-3">
                        <a href="{{ route('courses.index') }}" class="btn-ghost px-4 text-sm">
                            <x-icon name="book" class="size-5" /> Lihat kelas online
                        </a>
                        <a href="{{ route('courses.private') }}" class="btn-ghost px-4 text-sm">
                            <x-icon name="home" class="size-5" /> Ajukan kelas private
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    {{-- FAQ --}}
    <section>
        <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 md:py-16">
            <h2 class="text-4xl leading-none sm:text-5xl">Sering <span class="text-gradient">ditanyakan</span></h2>
            <div class="mt-8 divide-y divide-ink-line rounded-3xl ring-1 ring-ink-line">
                @foreach ($page['faqs'] as $faq)
                    <details class="group px-6 py-5 [&_summary::-webkit-details-marker]:hidden" @if ($loop->first) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-white">
                            {{ $faq['q'] }}
                            <x-icon name="arrow-right" class="size-5 shrink-0 text-brand-yellow transition duration-300 group-open:rotate-90" />
                        </summary>
                        <p class="mt-3 text-neutral-300">{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
