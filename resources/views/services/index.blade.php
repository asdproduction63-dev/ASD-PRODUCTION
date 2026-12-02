<x-layouts.app
    title="Layanan — ASD Production"
    description="Empat layanan ASD Production: Belajar Yuk!!, desain grafis, pembuatan website, dan fotografi.">

    @if (count($services))
        <x-service-tabs :services="$services" />
    @endif

    <section class="relative overflow-hidden border-b border-ink-line">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[28rem] rounded-full bg-brand-red/20 blur-3xl" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24">
            <x-breadcrumb :items="[['label' => 'Layanan']]" />
            <h1 class="mt-4 text-6xl sm:text-7xl">Layanan <span class="text-gradient">ASD Production</span></h1>
            <p class="mt-4 max-w-2xl text-lg text-neutral-300">Pilih bidang yang kamu butuhkan. Setiap layanan punya penjelasan, contoh karya, dan alur kerjanya sendiri.</p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
        @if (count($services))
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($services as $service)
                    <x-service-pillar :service="$service" :number="$loop->iteration" />
                @endforeach
            </div>
        @else
            <x-empty-state icon="pen" title="Layanan sedang disiapkan">
                Daftar layanan akan segera tampil di sini. Butuh bantuan sekarang? Hubungi lewat WhatsApp.
                <x-slot:actions>
                    <a href="{{ route('home') }}#kontak" class="btn-primary">Hubungi Saya</a>
                </x-slot:actions>
            </x-empty-state>
        @endif
    </section>
</x-layouts.app>
