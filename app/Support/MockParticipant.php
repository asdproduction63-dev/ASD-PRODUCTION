<?php

namespace App\Support;

/**
 * DATA CONTOH area peserta Belajar Yuk!!: satu peserta fiktif beserta pendaftaran dan materinya.
 * Dipakai DemoParticipantSeeder untuk mengisi database lokal; halaman peserta membaca database.
 * Juga berisi helper tampilan kecil (inisial, tautan perpanjang).
 */
class MockParticipant
{
    /**
     * Password akun peserta CONTOH yang dibuat DemoParticipantSeeder (hanya di luar produksi;
     * seeder itu menolak berjalan di produksi). Bukan akun sungguhan.
     */
    public const DEMO_PASSWORD = 'belajar-contoh';

    public static function participant(): array
    {
        return ['name' => 'Raka Pratama', 'email' => 'raka.contoh@example.com'];
    }

    /** @return list<array{course: string, status: string, enrolled_at: string, expired_at: ?string}> */
    public static function enrollments(): array
    {
        return [
            ['course' => 'matematika-smp', 'status' => 'active', 'enrolled_at' => '2026-11-03', 'expired_at' => '2027-01-31'],
            ['course' => 'ipa-smp', 'status' => 'active', 'enrolled_at' => '2026-11-28', 'expired_at' => '2027-02-28'],
            ['course' => 'tajwid-remaja', 'status' => 'expired', 'enrolled_at' => '2026-07-01', 'expired_at' => '2026-10-31'],
        ];
    }

    /** Inisial nama untuk avatar, mis. "Raka Pratama" → "RP". */
    public static function initials(string $name): string
    {
        return collect(preg_split('/\s+/', trim($name)))->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
    }

    /** Tautan WhatsApp resmi untuk memperpanjang akses kelas. */
    public static function renewUrl(string $courseTitle): string
    {
        return MockData::whatsappUrl(MockData::WHATSAPP, "Halo Kak Alif, saya ingin memperpanjang akses kelas \"{$courseTitle}\" Belajar Yuk!!.");
    }

    /** Satu materi kelas berdasarkan id, atau null. */
    public static function material(string $course, int $id): ?array
    {
        foreach (self::materials($course) as $material) {
            if ($material['id'] === $id) {
                return $material;
            }
        }

        return null;
    }

    /**
     * Lokasi file di disk privat (storage/app/private, kolom file_path_private).
     * HANYA dipakai server saat mengirim file; tidak pernah masuk ke HTML atau URL.
     */
    public static function privatePath(string $course, int $id): ?string
    {
        $material = self::material($course, $id);
        if ($material === null) {
            return null;
        }

        return "materi/{$course}/{$id}.".($material['file_type'] === 'Video' ? 'mp4' : 'pdf');
    }

    /** Materi per kelas (kolom course_materials; file_path_private tidak pernah dikirim ke tampilan). */
    public static function materials(string $course): array
    {
        $m = fn (int $id, string $title, string $type, bool $downloadable, ?string $description = null) =>
            compact('id', 'title', 'description') + ['file_type' => $type, 'is_downloadable' => $downloadable];

        return match ($course) {
            'matematika-smp' => [
                $m(1, 'Aljabar: bentuk dan operasi', 'PDF', true, 'Ringkasan materi dan contoh soal.'),
                $m(2, 'Persamaan linear satu variabel', 'Video', false, 'Rekaman sesi kelas, durasi 25 menit.'),
                $m(3, 'Latihan soal ulangan bab 1', 'PDF', true),
            ],
            'ipa-smp' => [
                $m(11, 'Gerak lurus dan gaya', 'PDF', true),
                $m(12, 'Percobaan sederhana: bidang miring', 'Video', false),
            ],
            'tajwid-remaja' => [
                $m(21, 'Hukum nun mati dan tanwin', 'PDF', true),
            ],
            default => [],
        };
    }
}
