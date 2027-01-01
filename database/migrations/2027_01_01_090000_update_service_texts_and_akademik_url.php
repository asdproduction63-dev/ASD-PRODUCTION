<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Teks layanan memakai sapaan "Anda" dan tautan BelajarYuk!! Akademik pindah ke domain sendiri.
 * Hanya kalimat yang masih persis sama yang diganti; isi yang sudah diubah manual tidak disentuh.
 */
return new class extends Migration
{
    private const SLUG = 'belajaryuk-akademik';

    private const OLD_URL = 'https://belajaryukakademik.vercel.app/';

    private const NEW_URL = 'https://by-akademik.asdcorp.id/';

    private const TEXTS = [
        "Kelas agama & Al-Qur'an serta akademik — online atau guru datang ke rumah." => "Kelas agama & Al-Qur'an serta akademik, online atau guru datang ke rumah.",
        'Jangkauan wilayah menyesuaikan ketersediaan guru — konfirmasi lewat WhatsApp.' => 'Jangkauan wilayah menyesuaikan ketersediaan guru. Konfirmasi lewat WhatsApp.',
        'Admin memastikan guru, jadwal, dan biaya bersama kamu.' => 'Admin memastikan guru, jadwal, dan biaya bersama Anda.',
        'Tanyakan lewat WhatsApp — jangkauan menyesuaikan ketersediaan guru di sekitar rumahmu.' => 'Tanyakan lewat WhatsApp. Jangkauan menyesuaikan ketersediaan guru di sekitar rumah Anda.',
        'Kita bahas karakter brand, target pelanggan, dan referensi yang kamu suka.' => 'Kita bahas karakter brand, target pelanggan, dan referensi yang Anda suka.',
        'Konsep terpilih disempurnakan sesuai masukanmu.' => 'Konsep terpilih disempurnakan sesuai masukan Anda.',
        'Kamu menerima file siap cetak dan siap unggah, lengkap dengan panduan pemakaian.' => 'Anda menerima file siap cetak dan siap unggah, lengkap dengan panduan pemakaian.',
        'Tampilan dirancang dulu supaya kamu bisa melihat hasilnya sebelum dibangun.' => 'Tampilan dirancang dulu supaya Anda bisa melihat hasilnya sebelum dibangun.',
        'Website dipasang di domainmu, plus panduan memperbarui konten sendiri.' => 'Website dipasang di domain Anda, plus panduan memperbarui konten sendiri.',
        'Sesi foto di studio atau lokasi pilihanmu.' => 'Sesi foto di studio atau lokasi pilihan Anda.',
    ];

    public function up(): void
    {
        $this->replaceTexts(self::TEXTS);
        DB::table('projects')->where('slug', self::SLUG)->where('live_url', self::OLD_URL)->update(['live_url' => self::NEW_URL]);
    }

    public function down(): void
    {
        $this->replaceTexts(array_flip(self::TEXTS));
        DB::table('projects')->where('slug', self::SLUG)->where('live_url', self::NEW_URL)->update(['live_url' => self::OLD_URL]);
    }

    private function replaceTexts(array $texts): void
    {
        $swap = fn ($value) => is_string($value) ? ($texts[$value] ?? $value) : $value;

        foreach (DB::table('services')->get(['id', 'short_description', 'page_content']) as $service) {
            $changes = [];

            if ($swap($service->short_description) !== $service->short_description) {
                $changes['short_description'] = $swap($service->short_description);
            }

            $content = json_decode($service->page_content ?? '', true);
            if (is_array($content)) {
                $updated = $content;
                array_walk_recursive($updated, function (&$value) use ($swap) {
                    $value = $swap($value);
                });
                if ($updated !== $content) {
                    $changes['page_content'] = json_encode($updated, JSON_THROW_ON_ERROR);
                }
            }

            if ($changes) {
                DB::table('services')->where('id', $service->id)->update($changes);
            }
        }
    }
};
