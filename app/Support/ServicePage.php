<?php

namespace App\Support;

use App\Models\Service;

/**
 * Konten halaman detail layanan yang siap tampil, dipakai bersama oleh halaman web dan API:
 * Service::pageContent() ditambah tautan WhatsApp siap pakai untuk setiap jalur layanan.
 */
class ServicePage
{
    public static function content(Service $service): array
    {
        $whatsapp = MockData::brand()['whatsapp'];
        $content = $service->pageContent();

        $content['paths'] = array_map(fn (array $path) => $path + [
            'whatsapp_url' => MockData::whatsappUrl(
                $whatsapp,
                $path['whatsapp'] ?? "Halo Kak Alif, saya tertarik dengan {$service->name}.",
            ),
        ], $content['paths']);

        return $content;
    }
}
