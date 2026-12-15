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
    /** Kontak resmi dari pemilik brand (Desember 2026). Satu-satunya tempat nomor & email ditulis. */
    public const WHATSAPP = '6287716873163'; // 0877-1687-3163

    public const EMAIL = 'asdproduction63@gmail.com';

    public static function brand(): array
    {
        $brand = [
            'brand_name' => 'ASD Production',
            'owner_name' => 'Alif Septiandy David',
            'tagline' => 'Desain, website, foto, dan kelas belajar, dikerjakan dengan tegas dan sepenuh hati.',
            'intro' => 'Lewat ASD Production saya membantu bisnis, komunitas, dan keluarga tampil lebih kuat: dari identitas visual, website, dan dokumentasi foto, sampai kelas belajar Belajar Yuk!!.',
            'whatsapp' => self::WHATSAPP,
            'email' => self::EMAIL,
            'accent_red' => '#E11D2E',
            'accent_yellow' => '#FACC15',
        ];

        $brand['whatsapp_display'] = self::phoneDisplay($brand['whatsapp']);
        $brand['whatsapp_url'] = self::whatsappUrl($brand['whatsapp'], 'Halo Kak Alif, saya lihat website ASD Production dan ingin bertanya tentang layanannya.');
        $brand['email_url'] = self::emailUrl('Kerja sama dengan ASD Production');

        return $brand;
    }

    /**
     * Tautan mailto ke email resmi. Semua tautan email di situs memakai ini,
     * supaya alamatnya selalu dari satu sumber (kolom email di atas).
     */
    public static function emailUrl(string $subject, ?string $body = null): string
    {
        return 'mailto:'.self::EMAIL.'?subject='.rawurlencode($subject).($body !== null ? '&body='.rawurlencode($body) : '');
    }

    /** "6287716873163" → "0877-1687-3163" (format nomor Indonesia yang mudah dibaca). */
    public static function phoneDisplay(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number);
        $local = str_starts_with($digits, '62') ? '0'.substr($digits, 2) : $digits;

        return implode('-', array_filter([substr($local, 0, 4), substr($local, 4, 4), substr($local, 8)]));
    }

    /**
     * Isi halaman Cerita Brand (data tiruan). Kunci mengikuti kolom brand_profiles
     * (logo_philosophy, color_philosophy, typography_philosophy, warna & font);
     * bagian berpoin (points) adalah rincian yang nanti diturunkan dari teks filosofi.
     * Kolom story sengaja kosong sampai pemilik brand menulis ceritanya sendiri.
     */
    public static function brandStory(): array
    {
        return self::brand() + [
            'primary_color' => '#0A0A0A',
            'heading_font' => 'Bebas Neue',
            'body_font' => 'Inter',
            'owner_role' => 'Desainer, pengembang web, fotografer & pengajar',
            // Inisial nama yang membentuk logo (dari teks pemilik brand).
            'owner_initials' => [
                ['letter' => 'A', 'word' => 'Alif', 'color' => '#E70000'],
                ['letter' => 'S', 'word' => 'Septiandy', 'color' => '#D4C800'],
                ['letter' => 'D', 'word' => 'David', 'color' => '#E70000'],
            ],
            // Paragraf tentang Alif, ditulis oleh pemilik brand. Sengaja kosong (tidak dikarang);
            // bagian ini otomatis tampil begitu diisi.
            'owner_bio' => [],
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

    /**
     * Isi halaman Kontak & Konsultasi (DATA TIRUAN, ganti dengan isi resmi).
     * Sengaja tanpa jam kerja atau janji waktu balas: itu harus datang dari pemilik brand.
     */
    public static function contactPage(): array
    {
        return [
            'steps' => [
                ['title' => 'Ceritakan kebutuhan', 'text' => 'Lewat WhatsApp, email, atau formulir: apa yang ingin dibuat, untuk siapa, dan kapan dibutuhkan.'],
                ['title' => 'Ngobrol & tanya jawab', 'text' => 'Saya pastikan kebutuhanmu dipahami dengan benar, termasuk contoh atau referensi bila ada.'],
                ['title' => 'Penawaran & jadwal', 'text' => 'Kamu menerima ruang lingkup, perkiraan biaya, dan jadwal pengerjaan sebelum mulai.'],
            ],
            'faqs' => [
                ['q' => 'Apakah konsultasi awal dikenakan biaya?', 'a' => 'Konsultasi awal gratis. Biaya baru dibahas setelah kebutuhanmu jelas, lewat penawaran tertulis.'],
                ['q' => 'Apa yang sebaiknya disiapkan sebelum menghubungi?', 'a' => 'Gambaran kebutuhan, contoh yang kamu suka (bila ada), perkiraan anggaran, dan tenggat waktu.'],
                ['q' => 'Bisa mengerjakan beberapa layanan sekaligus?', 'a' => 'Bisa, misalnya logo sekaligus website. Ceritakan semuanya di satu pesan agar penawarannya menyeluruh.'],
                ['q' => 'Bagaimana dengan kelas Belajar Yuk!!?', 'a' => 'Untuk kelas online, pilih kelas di daftar kelas lalu daftar. Untuk guru datang ke rumah, gunakan formulir kelas private.'],
            ],
        ];
    }

    /** Tautan wa.me dengan pesan pembuka yang sudah terisi. */
    public static function whatsappUrl(string $number, string $message = ''): string
    {
        // wa.me butuh kode negara: nomor lokal "0812..." → "62812..."
        $digits = preg_replace('/\D+/', '', $number);
        $url = 'https://wa.me/'.(str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits);

        return $message === '' ? $url : $url.'?text='.rawurlencode($message);
    }
}
