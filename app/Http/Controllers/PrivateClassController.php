<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrivateClassRequest;
use App\Support\MockCourses;
use App\Support\MockData;
use App\Support\PrivateClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PrivateClassController extends Controller
{
    /** GET /belajar-yuk/kelas-private: penjelasan & formulir pengajuan kelas private ke rumah. */
    public function show(): View
    {
        return view('courses.private', [
            'subjects' => PrivateClass::SUBJECTS,
            'otherSubject' => PrivateClass::OTHER_SUBJECT,
            'levels' => MockCourses::LEVELS,
            'days' => PrivateClass::DAYS,
            'times' => PrivateClass::TIMES,
            'whatsappUrl' => MockData::whatsappUrl(MockData::WHATSAPP, 'Halo Kak Alif, saya ingin bertanya tentang kelas private Belajar Yuk!! ke rumah.'),
            'quickWhatsappUrl' => MockData::whatsappUrl(MockData::WHATSAPP, PrivateClass::QUICK_TEMPLATE),
            'whatsappDisplay' => MockData::phoneDisplay(MockData::WHATSAPP),
        ]);
    }

    /**
     * POST /belajar-yuk/kelas-private: memvalidasi pengajuan.
     *
     * Penyimpanan ke tabel private_class_requests (dan notifikasi admin) menyusul di task backend.
     * Sampai saat itu pengajuan yang valid TIDAK disimpan; pemohon diarahkan mengirim data yang
     * sudah tersusun lewat WhatsApp, yang memang jalur tindak lanjut kelas private menurut PRD.
     */
    public function store(PrivateClassRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $subject = $data['subject'] === PrivateClass::OTHER_SUBJECT ? $data['subject_other'] : $data['subject'];
        $schedule = PrivateClass::schedule($data['preferred_days'], $data['preferred_time']);

        $text = implode("\n", array_filter([
            'Halo Kak Alif, saya ingin mengajukan kelas private Belajar Yuk!! ke rumah.',
            '',
            "Nama siswa: {$data['student_name']}",
            "Jenjang: {$data['level']}",
            "Mata pelajaran: {$subject}",
            "Wilayah: {$data['region']}",
            "Alamat: {$data['home_address']}",
            "Preferensi jadwal: {$schedule}",
            '',
            "Pemohon: {$data['requester_name']}",
            "No. WhatsApp: {$data['whatsapp']}",
            ! empty($data['email']) ? "Email: {$data['email']}" : null,
            ! empty($data['notes']) ? "Catatan: {$data['notes']}" : null,
        ], fn ($line) => $line !== null));

        return redirect()->to(route('courses.private').'#ajukan')->with('private_ready', [
            'name' => $data['student_name'],
            'subject' => $subject,
            'whatsapp_url' => MockData::whatsappUrl(MockData::WHATSAPP, $text),
            // Isi pesan ditampilkan apa adanya di layar konfirmasi (pratinjau + tombol salin).
            'message' => $text,
            'email_url' => MockData::emailUrl("Pengajuan kelas private: {$data['student_name']} ({$subject})", $text),
        ]);
    }
}
