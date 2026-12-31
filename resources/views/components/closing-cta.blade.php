{{-- Penutup halaman (DESIGN.md bagian 6): dua jalur, Studio dan Belajar Yuk!!. Dipasang oleh layouts.app.
     id="kontak" menjaga tautan lama /#kontak tetap berujung di ajakan menghubungi. --}}
<section id="kontak" class="asd-section scroll-mt-16 bg-asd-ink text-white" aria-labelledby="penutup-judul" data-no-reveal>
    <div class="asd-container grid grid-cols-[repeat(auto-fit,minmax(min(400px,100%),1fr))] gap-x-16 gap-y-11">
        <h2 id="penutup-judul" class="asd-heading-closing">Ceritakan apa yang sedang Anda siapkan.</h2>
        <div class="grid grid-cols-[repeat(auto-fit,minmax(min(220px,100%),1fr))] gap-7">
            <div class="flex flex-col items-start border-t-[3px] border-asd-red pt-5">
                <h3 class="asd-heading-item">Studio</h3>
                <p class="mt-2.5 mb-5 text-base leading-[1.55] text-asd-on-dark">Website, desain grafis, dan fotografi.</p>
                <a href="{{ route('contact') }}#kontak" class="btn-primary mt-auto">Mulai proyek</a>
            </div>
            <div class="flex flex-col items-start border-t-[3px] border-asd-yellow pt-5">
                <h3 class="asd-heading-item">Belajar Yuk!!</h3>
                <p class="mt-2.5 mb-5 text-base leading-[1.55] text-asd-on-dark">Kelas agama dan akademik.</p>
                <a href="{{ route('belajar-yuk') }}" class="btn-learn mt-auto">Lihat kelas</a>
            </div>
        </div>
    </div>
</section>
