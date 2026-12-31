{{-- Penutup halaman (DESIGN.md bagian 6): dua jalur, Studio dan Belajar Yuk!!. Dipasang oleh layouts.app. --}}
<section class="bg-asd-ink py-24 font-sans text-white" aria-labelledby="penutup-judul" data-no-reveal>
    <div class="asd-container">
        <h2 id="penutup-judul" class="asd-heading-closing max-w-[18ch]">Ceritakan apa yang sedang Anda siapkan.</h2>
        <div class="mt-14 grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] gap-12">
            <div class="flex flex-col items-start border-t-[3px] border-asd-red pt-5">
                <h3 class="asd-heading-item">Studio</h3>
                <p class="mt-2 mb-7 text-[17px] leading-[1.6] text-asd-on-dark">Desain grafis, website, dan fotografi untuk usaha atau acara Anda.</p>
                <a href="{{ route('contact') }}#kontak" class="btn-primary mt-auto">Mulai proyek</a>
            </div>
            <div class="flex flex-col items-start border-t-[3px] border-asd-yellow pt-5">
                <h3 class="asd-heading-item">Belajar Yuk!!</h3>
                <p class="mt-2 mb-7 text-[17px] leading-[1.6] text-asd-on-dark">Kelas online, atau guru datang ke rumah.</p>
                <a href="{{ route('belajar-yuk') }}" class="btn-learn mt-auto">Lihat kelas</a>
            </div>
        </div>
    </div>
</section>
