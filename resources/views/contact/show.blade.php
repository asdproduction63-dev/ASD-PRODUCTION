<x-layouts.app
    :closing="false"
    title="Kontak & Konsultasi | ASD Production"
    description="Hubungi ASD Production lewat WhatsApp, email, atau formulir untuk desain grafis, pembuatan website, fotografi, dan kelas Belajar Yuk!!. Konsultasi awal gratis.">

    <x-page-opener :crumbs="[['label' => 'Kontak']]"
        heading="Ceritakan kebutuhan Anda"
        lead="Konsultasi awal gratis. Biaya baru dibahas setelah kebutuhan jelas, lewat penawaran tertulis." />

    <section class="asd-section bg-asd-mist text-asd-ink">
        <div class="asd-container grid items-start gap-x-16 gap-y-12 lg:grid-cols-2">
            <div class="flex flex-col gap-10">
                <dl>
                    @foreach ([
                        ['WhatsApp', $brand['whatsapp_url'], $brand['whatsapp_display'], true],
                        ['Email', $brand['email_url'], $brand['email'], false],
                    ] as [$label, $url, $value, $external])
                        <div class="border-t border-asd-line-strong py-5">
                            <dt class="text-base text-asd-muted">{{ $label }}</dt>
                            <dd class="text-[clamp(20px,2vw,27px)] font-semibold tracking-[-0.02em]">
                                <a href="{{ $url }}" @if ($external) target="_blank" rel="noopener" @endif
                                   class="inline-flex min-h-11 items-center underline decoration-1 underline-offset-[6px] [overflow-wrap:anywhere] hover:text-asd-red-dark">{{ $value }}</a>
                            </dd>
                        </div>
                    @endforeach
                </dl>
                <div>
                    <h2 class="asd-heading-card pb-3">Yang sebaiknya disiapkan</h2>
                    <x-check-list :ruled="false" :items="['Gambaran kebutuhan', 'Contoh yang Anda suka, bila ada', 'Perkiraan anggaran', 'Tenggat waktu']" />
                </div>
                <div class="border-t-[3px] border-asd-yellow pt-5">
                    <h2 class="asd-heading-card">Mencari kelas Belajar Yuk!!?</h2>
                    <p class="pt-2 text-[17px] leading-[1.6] text-asd-muted">Kelas, jadwal, dan pendaftaran ada di situs Belajar Yuk!!.</p>
                    <div class="flex flex-wrap gap-x-7 pt-2">
                        @foreach (App\Support\BelajarYukLinks::sites() as $site)
                            <x-arrow-link :href="$site['url']" target="_blank" rel="noopener">Kelas {{ $site['title'] }}</x-arrow-link>
                        @endforeach
                    </div>
                </div>
            </div>

            <div id="kontak" class="scroll-mt-24">
                <x-contact-form :services="$services" :selected="$selectedService" />
            </div>
        </div>
    </section>

    <section id="lanjut" class="asd-section scroll-mt-14 bg-white text-asd-ink">
        <div class="asd-container">
            <h2 class="asd-heading-section mb-10">Setelah Anda menghubungi</h2>
            <x-work-steps />
        </div>
    </section>
</x-layouts.app>
