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

    /** Tautan wa.me dengan pesan pembuka yang sudah terisi. */
    public static function whatsappUrl(string $number, string $message = ''): string
    {
        $url = 'https://wa.me/'.preg_replace('/\D+/', '', $number);

        return $message === '' ? $url : $url.'?text='.rawurlencode($message);
    }
}
