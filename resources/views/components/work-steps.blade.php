{{-- Tiga langkah kerja: dipakai di Beranda dan Tentang. --}}
<ol {{ $attributes->merge(['class' => 'grid grid-cols-[repeat(auto-fit,minmax(min(280px,100%),1fr))] gap-8']) }}>
    @foreach ([
        ['Ceritakan kebutuhan', 'Lewat WhatsApp, email, atau formulir: apa yang ingin dibuat, untuk siapa, dan kapan dibutuhkan.'],
        ['Ngobrol dan tanya jawab', 'Kebutuhan Anda dipastikan dipahami dengan benar, termasuk contoh atau referensi bila ada.'],
        ['Penawaran dan jadwal', 'Anda menerima ruang lingkup, perkiraan biaya, dan jadwal pengerjaan sebelum mulai.'],
    ] as [$title, $text])
        <li class="border-t-[3px] border-asd-red pt-5">
            <h3 class="asd-heading-item">{{ $loop->iteration }}. {{ $title }}</h3>
            <p class="pt-2 text-[17px] leading-[1.6] text-asd-muted">{{ $text }}</p>
        </li>
    @endforeach
</ol>
