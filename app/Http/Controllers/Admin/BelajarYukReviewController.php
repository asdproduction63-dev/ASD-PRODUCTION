<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MockAdmin;
use App\Support\MockData;
use Illuminate\View\View;

/**
 * GET /admin/belajar-yuk: pratinjau panel peninjauan pendaftaran kelas & pengajuan kelas private.
 * DATA TIRUAN, tanpa login. Rute ini hanya didaftarkan di luar produksi (lihat routes/web.php);
 * login admin & penyimpanan status menyusul di task backend.
 */
class BelajarYukReviewController extends Controller
{
    public function __invoke(): View
    {
        $withWa = fn (array $row, string $greeting) => $row + [
            'whatsapp_url' => MockData::whatsappUrl($row['phone'], $greeting),
        ];

        $registrations = array_map(fn ($r) => $withWa($r, "Halo, kami dari Belajar Yuk!! ASD Production, menindaklanjuti pendaftaran kelas \"{$r['course']}\" untuk {$r['student']}."), MockAdmin::registrations());
        $requests = array_map(fn ($r) => $withWa($r, "Halo, kami dari Belajar Yuk!! ASD Production, menindaklanjuti pengajuan kelas private {$r['subject']} untuk {$r['student']}."), MockAdmin::privateRequests());

        return view('admin.belajar-yuk', [
            'registrations' => $registrations,
            'requests' => $requests,
            'registrationStatuses' => MockAdmin::REGISTRATION_STATUSES,
            'privateStatuses' => MockAdmin::PRIVATE_STATUSES,
        ]);
    }
}
