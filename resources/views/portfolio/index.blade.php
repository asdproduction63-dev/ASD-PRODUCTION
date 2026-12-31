<x-layouts.app
    title="Portofolio | ASD Production"
    description="Galeri karya ASD Production: desain grafis, pembuatan website, fotografi, dan Belajar Yuk!!, dikelompokkan per layanan.">

    <x-page-opener :crumbs="[['label' => 'Karya']]"
        heading="Karya yang bisa Anda lihat sendiri"
        lead="Website dan aplikasi, desain, serta foto. Setiap karya mencantumkan pemiliknya, dan contoh diberi tanda." />

    <section class="bg-white pt-14 pb-24 text-asd-ink">
        <div class="asd-container">
            @if (count($works))
                {{-- Saringan berjalan di browser; tanpa JavaScript semua karya tampil. Alamat /karya#karya-{slug} langsung menyaring. --}}
                <div x-data="{
                        filter: 'all',
                        counts: @js(collect($groups)->pluck('count', 'slug')->put('all', count($works))),
                        read() {
                            const slug = location.hash.replace('#karya-', '');
                            this.filter = slug in this.counts ? slug : 'all';
                        },
                        set(slug) {
                            this.filter = slug;
                            history.replaceState(null, '', slug === 'all' ? location.pathname : '#karya-' + slug);
                        },
                     }" x-init="read()" @hashchange.window="read()">
                    <h2 class="sr-only">Daftar karya</h2>
                    <div role="group" aria-label="Saring karya" class="flex flex-wrap gap-2.5">
                        @foreach ([['slug' => 'all', 'name' => 'Semua'], ...$groups] as $group)
                            <button type="button" id="karya-{{ $group['slug'] }}" @click="set(@js($group['slug']))"
                                    :aria-pressed="filter === @js($group['slug'])"
                                    :class="filter === @js($group['slug']) ? 'bg-asd-ink text-white' : 'bg-white hover:bg-asd-mist'"
                                    class="min-h-[46px] scroll-mt-28 rounded-[2px] border border-asd-ink px-5 py-2.5 text-[17px] font-semibold transition-colors">{{ $group['name'] }}</button>
                        @endforeach
                    </div>
                    <p class="pt-4 pb-8 text-base text-asd-muted" aria-live="polite"><span x-text="counts[filter]">{{ count($works) }}</span> karya</p>

                    <div class="grid grid-cols-[repeat(auto-fill,minmax(min(340px,100%),1fr))] gap-x-7 gap-y-[52px]">
                        @foreach ($works as $work)
                            <x-work-card :work="$work" show-service data-karya="{{ $work['group'] }}"
                                         x-show="filter === 'all' || filter === '{{ $work['group'] }}'" />
                        @endforeach
                    </div>

                    @foreach ($groups as $group)
                        @if ($group['count'] === 0)
                            <div x-show="filter === @js($group['slug'])" x-cloak class="flex flex-col items-start gap-3 border-t border-asd-line-strong pt-6">
                                <h3 class="asd-heading-card">Karya {{ $group['name'] }} segera hadir</h3>
                                <p class="text-[17px] text-asd-muted">Karya untuk layanan ini sedang disiapkan.</p>
                                <x-arrow-link :href="$group['url']">Tentang {{ $group['name'] }}</x-arrow-link>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <h2 class="asd-heading-section">Portofolio sedang disiapkan</h2>
                <p class="pt-4 pb-6 text-lg leading-[1.6] text-asd-muted">Karya akan segera tampil di sini. Sementara itu, Anda bisa meminta contoh karya.</p>
                <a href="{{ route('contact') }}" class="btn-primary">Hubungi kami</a>
            @endif
        </div>
    </section>
</x-layouts.app>
