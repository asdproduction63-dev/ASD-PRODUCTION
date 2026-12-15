<x-layouts.participant title="Akses berakhir">
    <section class="mx-auto max-w-2xl px-4 py-16 sm:px-6 md:py-20">
        <x-empty-state icon="lock" title="Akses kelas sudah berakhir">
            Materi {{ $course['title'] }} hanya bisa dibuka selama aksesmu aktif. Perpanjang lewat WhatsApp, admin akan membuka kembali aksesmu.
            <x-slot:actions>
                <a href="{{ $renewUrl }}" target="_blank" rel="noopener" class="btn-primary">
                    <x-icon name="whatsapp" class="size-4" /> Perpanjang lewat WhatsApp
                </a>
                <a href="{{ route('participant.courses') }}" class="btn-ghost">Kembali ke Kelas Saya</a>
            </x-slot:actions>
        </x-empty-state>
    </section>
</x-layouts.participant>
