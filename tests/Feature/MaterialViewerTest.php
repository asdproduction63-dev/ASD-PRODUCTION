<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterialViewerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-03 10:00:00');
        $this->seed(\Database\Seeders\DemoParticipantSeeder::class);
        $this->actingAs(\App\Models\User::where('email', \App\Support\MockParticipant::participant()['email'])->sole());
    }
    private const PAGE = '/belajar-yuk/kelas-saya/matematika-smp/materi/';

    public function test_downloadable_pdf_is_shown_in_viewer_with_signed_links(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materi/matematika-smp/1.pdf', '%PDF-contoh');

        $response = $this->get(self::PAGE.'1')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Materi 1 dari 3 · PDF')
            ->assertSee('Aljabar: bentuk dan operasi')
            ->assertSee('Unduh PDF');
        $html = $response->getContent();

        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertMatchesRegularExpression('#<iframe src="[^"]+/materi/1/berkas\?expires=\d+&amp;signature=[0-9a-f]{64}"#', $html);
        $this->assertMatchesRegularExpression('#href="[^"]+/materi/1/berkas\?expires=\d+&amp;unduh=1&amp;signature=[0-9a-f]{64}"#', $html);
        $this->assertStringNotContainsString('materi/matematika-smp/1.pdf', $html);
    }

    public function test_view_only_video_has_no_download_button(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materi/matematika-smp/2.mp4', 'video-contoh');

        $html = $this->get(self::PAGE.'2')->assertOk()->assertDontSee('Unduh Video')->getContent();

        $this->assertStringContainsString('<video', $html);
        $this->assertStringContainsString('controlslist="nodownload"', $html);
        $this->assertStringNotContainsString('unduh=1', $html);
    }

    public function test_missing_file_shows_placeholder_instead_of_broken_viewer(): void
    {
        Storage::fake('local');

        $html = $this->get(self::PAGE.'1')->assertOk()->assertSee('File belum diunggah')->getContent();

        $this->assertStringNotContainsString('<iframe', $html);
        $this->assertStringNotContainsString('Unduh PDF', $html);
    }

    public function test_previous_and_next_navigation(): void
    {
        Storage::fake('local');

        $first = $this->get(self::PAGE.'1')->getContent();
        $this->assertStringNotContainsString('rel="prev"', $first);
        $this->assertMatchesRegularExpression('#href="[^"]+/materi/2" rel="next"#', $first);

        $last = $this->get(self::PAGE.'3')->getContent();
        $this->assertMatchesRegularExpression('#href="[^"]+/materi/2" rel="prev"#', $last);
        $this->assertStringContainsString('Kembali ke daftar materi', $last);
    }

    public function test_access_guard_applies_to_viewer(): void
    {
        $this->get('/belajar-yuk/kelas-saya/tajwid-remaja/materi/6')->assertForbidden()->assertSee('Akses kelas sudah berakhir');
        $this->get('/belajar-yuk/kelas-saya/iqro-anak/materi/1')->assertNotFound();
        $this->get(self::PAGE.'999')->assertNotFound();
        // Materi kelas lain tidak bisa dibuka lewat slug kelas ini
        $this->get(self::PAGE.'4')->assertNotFound();
    }
}
