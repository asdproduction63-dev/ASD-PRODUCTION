<?php

namespace App\Support;

/**
 * DATA TIRUAN untuk pratinjau panel admin Belajar Yuk!!. Semua nama, nomor, dan alamat fiktif.
 * Nanti diganti query ke pendaftaran (enrollments) dan private_class_requests.
 */
class MockAdmin
{
    /** Status pendaftaran kelas online sebelum/sesudah dikonfirmasi (aktif = enrollments.status active). */
    public const REGISTRATION_STATUSES = [
        'new' => ['label' => 'Baru', 'tone' => 'yellow'],
        'contacted' => ['label' => 'Dihubungi', 'tone' => 'blue'],
        'active' => ['label' => 'Aktif', 'tone' => 'green'],
        'cancelled' => ['label' => 'Batal', 'tone' => 'gray'],
    ];

    /** Status pengajuan kelas private (enum private_class_requests.status di PRD). */
    public const PRIVATE_STATUSES = [
        'new' => ['label' => 'Baru', 'tone' => 'yellow'],
        'contacted' => ['label' => 'Dihubungi', 'tone' => 'blue'],
        'scheduled' => ['label' => 'Terjadwal', 'tone' => 'green'],
        'closed' => ['label' => 'Selesai', 'tone' => 'gray'],
    ];

    public static function registrations(): array
    {
        $r = fn (int $id, string $student, ?string $guardian, string $course, string $level, string $phone, string $email, string $status, string $at, ?string $notes = null) =>
            compact('id', 'student', 'guardian', 'course', 'level', 'phone', 'email', 'status', 'at', 'notes');

        return [
            $r(101, 'Zahra Putri', 'Bu Rina', 'Mengaji Iqro untuk Anak', 'Anak', '0812-0000-0101', 'rina.contoh@example.com', 'new', '2026-12-02 19:40', 'Sudah sampai Iqro 2.'),
            $r(102, 'Fajar Nugroho', null, 'Matematika SMP', 'SMP', '0812-0000-0102', 'fajar.contoh@example.com', 'new', '2026-12-02 16:05'),
            $r(103, 'Dewi Lestari', null, 'Bahasa Inggris Percakapan', 'Dewasa', '0812-0000-0103', 'dewi.contoh@example.com', 'contacted', '2026-12-01 10:12', 'Ingin fokus untuk wawancara kerja.'),
            $r(104, 'Raka Pratama', 'Pak Andi', 'IPA Terpadu SMP', 'SMP', '0812-0000-0104', 'andi.contoh@example.com', 'active', '2026-11-28 08:30'),
            $r(105, 'Nadia Salsabila', null, 'Tahsin Al-Qur\'an Dewasa', 'Dewasa', '0812-0000-0105', 'nadia.contoh@example.com', 'cancelled', '2026-11-25 20:15'),
        ];
    }

    public static function privateRequests(): array
    {
        $p = fn (int $id, string $student, string $requester, string $subject, string $level, string $region, string $address, string $schedule, string $phone, string $status, string $at, ?string $notes = null) =>
            compact('id', 'student', 'requester', 'subject', 'level', 'region', 'address', 'schedule', 'phone', 'status', 'at', 'notes');

        return [
            $p(201, 'Alya Rahma', 'Ibu Sari', 'Mengaji & Tahsin', 'SD', 'Ciputat, Tangerang Selatan', 'Jl. Contoh No. 1, RT 01/RW 01', 'Senin, Rabu · Sore (15.00–18.00)', '0812-0000-0201', 'new', '2026-12-02 18:20', 'Anak pemalu, mohon guru yang sabar.'),
            $p(202, 'Bima Saputra', 'Pak Hadi', 'Matematika', 'SMA', 'Pamulang, Tangerang Selatan', 'Jl. Contoh No. 2, RT 02/RW 03', 'Sabtu · Pagi (08.00–11.00)', '0812-0000-0202', 'contacted', '2026-12-01 14:45'),
            $p(203, 'Citra Ayu', 'Ibu Wulan', 'Bahasa Inggris', 'SMP', 'Depok', 'Jl. Contoh No. 3, RT 04/RW 02', 'Selasa, Kamis · Malam (18.30–21.00)', '0812-0000-0203', 'scheduled', '2026-11-27 09:10'),
            $p(204, 'Dimas Arya', 'Pak Joko', 'Hafalan Al-Qur\'an', 'Anak', 'Bintaro, Tangerang Selatan', 'Jl. Contoh No. 4, RT 05/RW 01', 'Minggu · Pagi (08.00–11.00)', '0812-0000-0204', 'closed', '2026-11-20 19:00'),
        ];
    }
}
