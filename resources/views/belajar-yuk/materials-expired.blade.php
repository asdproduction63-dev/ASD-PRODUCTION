<x-layouts.participant title="Akses berakhir">
    <section class="bg-white py-16 text-asd-ink">
        <div class="asd-container">
            <div class="flex max-w-[44em] flex-col items-start gap-5">
                <x-icon name="lock" class="size-8 text-asd-red" />
                <h1 class="asd-heading-section">Akses kelas sudah berakhir</h1>
                <p class="text-lg leading-[1.6] text-asd-muted">Materi {{ $course['title'] }} hanya bisa dibuka selama akses Anda aktif. Perpanjang lewat WhatsApp, admin akan membuka kembali akses Anda.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ $renewUrl }}" target="_blank" rel="noopener" class="btn-primary"><x-icon name="whatsapp" class="size-5" /> Perpanjang lewat WhatsApp</a>
                    <a href="{{ route('participant.courses') }}" class="btn-outline">Kembali ke Kelas Saya</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.participant>
