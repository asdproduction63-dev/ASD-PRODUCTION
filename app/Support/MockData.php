<?php

namespace App\Support;

/**
 * Profil brand sementara.
 *
 * Layanan dan karya sudah dari database (lihat App\Services\HomeSummary).
 * Profil brand menyusul ke tabel brand_profiles di fitur Cerita Brand;
 * sampai saat itu datanya diambil dari sini. Kunci array mengikuti kolom tabel tersebut.
 */
class MockData
{
    public static function brand(): array
    {
        $brand = [
            'brand_name' => 'ASD Production',
            'owner_name' => 'Alif Septiandy David',
            'tagline' => 'Desain, website, foto, dan kelas belajar — dikerjakan dengan tegas dan sepenuh hati.',
            'intro' => 'Lewat ASD Production saya membantu bisnis, komunitas, dan keluarga tampil lebih kuat — dari identitas visual, website, dan dokumentasi foto, sampai kelas belajar Belajar Yuk!!.',
            'whatsapp' => '6281234567890',
            'email' => 'halo@asdproduction.id',
            'accent_red' => '#E11D2E',
            'accent_yellow' => '#FACC15',
        ];

        $brand['whatsapp_url'] = self::whatsappUrl($brand['whatsapp'], 'Halo Kak Alif, saya lihat website ASD Production dan ingin bertanya tentang layanannya.');
        $brand['email_url'] = 'mailto:'.$brand['email'].'?subject='.rawurlencode('Kerja sama dengan ASD Production');

        return $brand;
    }

    /**
     * Isi halaman Cerita Brand (data tiruan). Kunci mengikuti kolom brand_profiles
     * (story, logo_philosophy, color_philosophy, typography_philosophy, warna & font);
     * bagian berpoin (points) adalah rincian yang nanti diturunkan dari teks filosofi.
     */
    public static function brandStory(): array
    {
        return self::brand() + [
            'primary_color' => '#0A0A0A',
            'heading_font' => 'Bebas Neue',
            'body_font' => 'Inter',
            'story' => [
                'ASD Production lahir dari kebiasaan sederhana: membantu orang-orang di sekitar saya tampil lebih baik. Awalnya sebuah logo untuk usaha teman, lalu poster kegiatan masjid, website sekolah, dan dokumentasi acara keluarga.',
                'Lama-kelamaan, kebiasaan itu menjadi brand. ASD diambil dari inisial nama saya — Alif Septiandy David — sebagai janji bahwa setiap karya dikerjakan langsung, dengan tanggung jawab pribadi.',
                'Hari ini ASD Production mencakup desain grafis, pembuatan website, fotografi, dan Belajar Yuk!! — kelas mengaji serta pelajaran akademik. Semuanya berangkat dari niat yang sama: berkarya dengan tegas, rapi, dan sepenuh hati.',
            ],
            'owner_role' => 'Desainer, pengembang web, fotografer & pengajar',
            // Filosofi di bawah ini diambil dari dokumen resmi "LOGO DAN PILOSOPI" (A4 - 2 & A4 - 3).
            // Teks dari pemilik brand (Desember 2026).
            'friendship' => [
                'title' => 'Dibangun oleh dua sahabat',
                'text' => 'ASD Production dibangun oleh dua orang sahabat yang selalu bersama dalam keadaan apa pun. Persahabatan dan kebersamaan itulah yang menjadi fondasi ASD Production, seperti lingkaran pada logo yang tidak terputus.',
            ],
            'logo_philosophy' => [
                'summary' => 'Logo ASD Production dibentuk dari inisial nama Alif Septiandy David. Ketiga huruf A, S, dan D disusun menjadi satu lingkaran utuh, melambangkan kesatuan, kekompakan, dan tujuan yang terus berjalan. Warna merah menggambarkan keberanian, semangat, dan kekuatan. Gradasi kuning ke oranye pada huruf S di tengah melambangkan kreativitas, optimisme, dan inovasi yang menjadi inti dari setiap karya. Huruf yang tegas dan latar yang gelap membuat logo terlihat kuat, profesional, dan modern.',
                'points' => [
                    ['title' => 'Lingkaran', 'text' => 'Melambangkan kesatuan, kesempurnaan, dan kesinambungan, menegaskan bahwa ASD Production memiliki visi jangka panjang dan selalu berkembang.'],
                    ['title' => 'Huruf "ASD" yang kokoh dan simetris', 'text' => 'Menunjukkan stabilitas dan keandalan.'],
                    ['title' => 'Huruf "ASD" yang menyatu', 'text' => 'Menyatu dalam bentuk lingkaran, memperkuat identitas dan memberikan kesan eksklusif.'],
                    ['title' => 'Teks "ASD Production"', 'text' => 'Di bagian bawah dengan warna merah, memperjelas branding dan memberikan keseimbangan visual.'],
                ],
            ],
            'typography_philosophy' => [
                'summary' => 'Font Bebas Neue digunakan untuk memberikan kesan modern, kokoh, dan profesional. Font ini memiliki bentuk huruf yang tegas dan geometris, mencerminkan kredibilitas dan ketegasan dalam branding ASD Production.',
                'points' => [
                    ['title' => 'Tegas & geometris', 'text' => 'Mencerminkan kredibilitas dan ketegasan dalam branding ASD Production.'],
                    ['title' => 'Karakter uppercase', 'text' => 'Memberikan nuansa autoritatif dan berwibawa, menunjukkan bahwa ASD Production memiliki kepercayaan diri dan kejelasan visi.'],
                ],
            ],
            'color_philosophy' => [
                'summary' => 'Merah dan kuning adalah dua warna utama logo ASD Production, dipadukan dalam gradasi di atas latar hitam.',
                'swatches' => [
                    ['name' => 'Merah', 'hex' => '#E70000', 'meaning' => 'Melambangkan semangat, kekuatan, dan keberanian, menunjukkan bahwa ASD Production adalah brand yang berani mengambil langkah besar dan memiliki energi yang tinggi.'],
                    ['name' => 'Kuning', 'hex' => '#D4C800', 'meaning' => 'Merepresentasikan kreativitas, inovasi, dan optimisme, menegaskan bahwa ASD Production tidak hanya kuat, tetapi juga berpikir maju dan inovatif.'],
                    ['name' => 'Hitam', 'hex' => '#000000', 'meaning' => 'Huruf yang tegas dan latar yang gelap membuat logo terlihat kuat, profesional, dan modern.'],
                ],
                // Warna gradasi seperti pada logo: merah gelap → merah → oranye → kuning
                'gradient_stops' => ['#9A0000', '#E70000', '#EC9000', '#D4C800'],
                'gradient' => 'Gradasi dari merah ke kuning menciptakan harmoni antara kekuatan dan kreativitas, menggambarkan keseimbangan antara kegigihan dan ide-ide segar dalam produksi dan branding.',
            ],
            'closing' => 'Secara keseluruhan, logo ini mencerminkan sosok yang kuat, berani, inovatif, dan berorientasi pada kesuksesan, sekaligus menciptakan daya ingat yang tinggi bagi audiens.',
        ];
    }

    /** Tautan wa.me dengan pesan pembuka yang sudah terisi. */
    public static function whatsappUrl(string $number, string $message = ''): string
    {
        $url = 'https://wa.me/'.preg_replace('/\D+/', '', $number);

        return $message === '' ? $url : $url.'?text='.rawurlencode($message);
    }
}
