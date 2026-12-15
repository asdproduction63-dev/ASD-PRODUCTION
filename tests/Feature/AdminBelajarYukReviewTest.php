<?php

namespace Tests\Feature;

use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminBelajarYukReviewTest extends TestCase
{
    public function test_review_page_lists_registrations_and_private_requests(): void
    {
        $html = $this->get('/admin/belajar-yuk')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('Pratinjau admin · data tiruan')
            ->assertSee('Pendaftaran kelas')
            ->assertSee('Pengajuan private')
            ->getContent();

        // Ringkasan: 2 pendaftaran baru, 1 pengajuan private baru, 1 terjadwal
        $this->assertMatchesRegularExpression('#Pendaftaran baru</dt>\s*<dd[^>]*>2</dd>#', $html);
        $this->assertMatchesRegularExpression('#Pengajuan private baru</dt>\s*<dd[^>]*>1</dd>#', $html);

        // Status sesuai PRD untuk pengajuan private
        foreach (['Baru', 'Dihubungi', 'Terjadwal', 'Selesai'] as $label) {
            $this->assertStringContainsString('>'.$label.'</', $html);
        }

        // Tombol WhatsApp ke nomor pemohon (0812… → 62812…)
        $this->assertStringContainsString('https://wa.me/6281200000201?text=', $html);
        $this->assertStringContainsString('Belum tersimpan (data tiruan)', $html);
        $this->assertStringContainsString(' Des 2026, ', $html); // tanggal berbahasa Indonesia
    }

    public function test_review_page_is_not_registered_in_production(): void
    {
        $this->app['env'] = 'production';
        Route::setRoutes(new RouteCollection);
        require base_path('routes/web.php');
        Route::getRoutes()->refreshNameLookups();

        $this->assertFalse(Route::has('admin.belajar-yuk'));
        $this->assertTrue(Route::has('home'));
    }
}
