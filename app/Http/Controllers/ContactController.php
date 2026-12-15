<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Service;
use App\Support\MockData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /** GET /kontak: halaman Kontak & Konsultasi (jalur kontak, alur konsultasi, formulir, FAQ). */
    public function show(Request $request): View
    {
        $services = Service::active()->get(['slug', 'name']);

        return view('contact.show', [
            'brand' => MockData::brand(),
            'page' => MockData::contactPage(),
            'services' => $services->map(fn (Service $s) => [
                'slug' => $s->slug,
                'name' => $s->name,
                'icon' => $s->iconName(),
            ])->all(),
            // ?layanan=slug → layanan itu langsung terpilih di formulir
            'selectedService' => $services->firstWhere('slug', $request->query('layanan'))?->slug,
        ]);
    }

    /**
     * POST /kontak — memvalidasi formulir kontak.
     *
     * Penyimpanan ke tabel contact_messages menyusul di task backend. Sampai saat itu pesan yang
     * sudah valid TIDAK disimpan; pengunjung diarahkan ke langkah terakhir: mengirim isi formulir
     * yang sudah tersusun lewat WhatsApp atau email, supaya pesannya benar-benar sampai.
     */
    public function store(ContactRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $brand = MockData::brand();
        $serviceName = isset($data['service']) ? Service::where('slug', $data['service'])->value('name') : null;

        $lines = array_filter([
            "Halo Kak Alif, saya {$data['name']}.",
            $serviceName ? "Layanan: {$serviceName}" : null,
            "Email: {$data['email']}",
            ! empty($data['phone']) ? "No. WhatsApp: {$data['phone']}" : null,
            '',
            $data['message'],
        ], fn ($line) => $line !== null);
        $text = implode("\n", $lines);

        $subject = 'Pesan dari '.$data['name'].($serviceName ? " ({$serviceName})" : '');

        return redirect()->to(ContactRequest::backToForm())->with('contact_ready', [
            'name' => $data['name'],
            'whatsapp_url' => MockData::whatsappUrl($brand['whatsapp'], $text),
            'message' => $text, // pratinjau di layar konfirmasi
            'email_url' => MockData::emailUrl($subject, $text),
        ]);
    }
}
