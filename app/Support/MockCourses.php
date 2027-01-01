<?php

namespace App\Support;

/**
 * Kelas online Belajar Yuk!! (data tiruan fase frontend).
 * Kunci mengikuti kolom tabel courses di PRD; nanti diganti query ke tabel tersebut.
 * Harga (price) null = pengunjung menanyakannya ke admin; isi angka rupiah per bulan untuk menampilkannya.
 * "topics" adalah rincian materi yang nanti diturunkan dari deskripsi / materi kelas.
 */
class MockCourses
{
    /** Kategori kelas: nilai enum di database → label & slug untuk URL (?kategori=). */
    public const CATEGORIES = [
        'agama_quran' => ['label' => "Agama & Al-Qur'an", 'slug' => 'agama-quran', 'icon' => 'book'],
        'akademik' => ['label' => 'Akademik', 'slug' => 'akademik', 'icon' => 'pen'],
    ];

    /** Urutan jenjang dari termuda, untuk pilihan penyaring. */
    public const LEVELS = ['Anak', 'SD', 'SMP', 'SMA', 'Dewasa'];

    public static function all(): array
    {
        $c = fn (string $slug, string $title, string $category, string $subject, string $level, string $schedule, ?int $price, int $minutes, string $description, array $topics) => compact('slug', 'title', 'category', 'subject', 'level', 'description', 'topics') + [
            'schedule_note' => $schedule,
            'price' => $price,
            'session_duration_minutes' => $minutes,
        ];

        return [
            $c('iqro-anak', 'Mengaji Iqro untuk Anak', 'agama_quran', 'Mengaji', 'Anak', 'Senin & Rabu, 16.00 WIB', null, 45,
                'Belajar mengenal huruf hijaiyah sampai lancar membaca Iqro, dengan suasana yang menyenangkan untuk anak.',
                ['Mengenal huruf hijaiyah', 'Harakat dan cara membacanya', 'Membaca Iqro jilid 1 sampai 6 secara bertahap', 'Doa-doa harian pendek']),
            $c('tahsin-dewasa', 'Tahsin Al-Qur\'an Dewasa', 'agama_quran', 'Tahsin', 'Dewasa', 'Sabtu, 08.00 WIB', null, 60,
                'Memperbaiki makhraj dan bacaan Al-Qur\'an secara bertahap, cocok untuk pekerja dan mahasiswa.',
                ['Makhraj dan sifat huruf', 'Panjang pendek bacaan (mad)', 'Latihan membaca surat pilihan', 'Koreksi bacaan per peserta']),
            $c('hafalan-juz-30', 'Hafalan Juz 30', 'agama_quran', 'Hafalan', 'SD', 'Selasa & Kamis, 16.00 WIB', null, 45,
                'Menghafal surat-surat pendek dengan metode setoran dan murojaah rutin.',
                ['Setoran hafalan surat pendek', 'Murojaah (mengulang) bersama', 'Arti singkat surat yang dihafal', 'Target hafalan per bulan']),
            $c('tajwid-remaja', 'Tajwid untuk Remaja', 'agama_quran', 'Tajwid', 'SMP', 'Jumat, 19.30 WIB', null, 60,
                'Memahami hukum bacaan tajwid lewat latihan langsung dan contoh ayat.',
                ['Hukum nun mati dan tanwin', 'Hukum mim mati', 'Mad dan waqaf', 'Praktik membaca dengan tajwid']),
            $c('matematika-sd', 'Matematika Dasar SD', 'akademik', 'Matematika', 'SD', 'Senin & Kamis, 15.30 WIB', null, 60,
                'Penguatan konsep berhitung, pecahan, dan soal cerita sesuai kurikulum sekolah.',
                ['Operasi hitung dan perkalian', 'Pecahan dan desimal', 'Soal cerita sehari-hari', 'Latihan soal ulangan']),
            $c('matematika-smp', 'Matematika SMP', 'akademik', 'Matematika', 'SMP', 'Selasa & Jumat, 18.30 WIB', null, 90,
                'Pendampingan materi aljabar, geometri, dan persiapan ujian sekolah.',
                ['Aljabar dan persamaan linear', 'Geometri dan bangun ruang', 'Statistika dasar', 'Pembahasan soal ujian']),
            $c('ipa-smp', 'IPA Terpadu SMP', 'akademik', 'IPA', 'SMP', 'Rabu, 18.30 WIB', null, 90,
                'Fisika, kimia, dan biologi dasar dengan percobaan sederhana yang bisa dilakukan di rumah.',
                ['Gerak, gaya, dan energi', 'Zat dan perubahannya', 'Sistem organ manusia', 'Percobaan sederhana di rumah']),
            $c('bahasa-inggris-percakapan', 'Bahasa Inggris Percakapan', 'akademik', 'Bahasa Inggris', 'Dewasa', 'Sabtu, 10.00 WIB', null, 60,
                'Latihan berbicara bahasa Inggris untuk kebutuhan sehari-hari dan pekerjaan.',
                ['Perkenalan dan obrolan sehari-hari', 'Kosakata untuk pekerjaan', 'Latihan pelafalan', 'Simulasi percakapan dan wawancara']),
        ];
    }

    /** Kelas berdasarkan slug, atau null. */
    public static function find(string $slug): ?array
    {
        foreach (self::all() as $course) {
            if ($course['slug'] === $slug) {
                return $course;
            }
        }

        return null;
    }

    /** Tambahkan data tampilan: label kategori, harga terformat, tautan detail & pendaftaran WhatsApp. */
    public static function present(array $course): array
    {
        $category = self::CATEGORIES[$course['category']];

        return $course + [
            'category_label' => $category['label'],
            'category_slug' => $category['slug'],
            'category_icon' => $category['icon'],
            'price_label' => self::rupiah($course['price']),
            'url' => route('courses.show', $course['slug']),
            'whatsapp_url' => MockData::whatsappUrl(
                MockData::brand()['whatsapp'],
                "Halo Kak Alif, saya ingin mendaftar kelas \"{$course['title']}\" Belajar Yuk!!.\nNama peserta: \nJenjang: ",
            ),
            'ask' => self::askLinks($course['title']),
        ];
    }

    /** Tautan menanyakan harga kelas ke admin. */
    public static function askLinks(string $title): array
    {
        $text = "Halo Kak Alif, saya ingin menanyakan harga kelas \"{$title}\" Belajar Yuk!!.";

        return [
            'title' => $title,
            'whatsapp' => MockData::whatsappUrl(MockData::WHATSAPP, $text),
            'email' => MockData::emailUrl("Tanya harga kelas {$title}", $text),
        ];
    }

    /** Ubah slug URL (?kategori=agama-quran) menjadi nilai enum, atau null bila tidak dikenal. */
    public static function categoryFromSlug(?string $slug): ?string
    {
        foreach (self::CATEGORIES as $key => $category) {
            if ($category['slug'] === $slug) {
                return $key;
            }
        }

        return null;
    }

    /** "Rp150.000" */
    public static function rupiah(?int $amount): ?string
    {
        return $amount === null ? null : 'Rp'.number_format($amount, 0, ',', '.');
    }
}
