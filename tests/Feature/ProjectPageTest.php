<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Support\WorkHighlights;
use Database\Seeders\LiveWebsiteSeeder;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_detail_shows_info_cta_and_related_projects(): void
    {
        $this->get('/karya/identitas-kedai-kopi-nusantara')
            ->assertOk()
            ->assertSee('<title>Identitas Kedai Kopi Nusantara (Karya Desain Grafis) | ASD Production</title>', false)
            ->assertSee('Kedai Kopi Nusantara')                         // klien
            ->assertSee(rawurlencode('"Identitas Kedai Kopi Nusantara"'), false) // pesan WA menyebut karya
            ->assertSee('Kampanye Ramadan Masjid Al-Ikhlas')            // karya lain di layanan sama
            ->assertDontSee('Wisuda Angkatan 2025');                    // layanan lain
    }

    public function test_prev_next_follow_gallery_order_within_service(): void
    {
        // Urutan galeri Desain Grafis: Kampanye Ramadan (2025), Identitas Kedai Kopi (2025),
        // Rebranding Toko Jaya (2024, pilihan), Undangan Pernikahan (2023, bukan pilihan).
        $order = \App\Models\Service::where('slug', 'desain-grafis')->first()
            ->projects()->published()->galleryOrder()->pluck('slug')->all();
        $this->assertSame('undangan-pernikahan-minimalis', end($order));

        $first = $this->get('/karya/'.$order[0])->assertOk()->getContent();
        $this->assertStringNotContainsString('rel="prev"', $first);
        $this->assertStringContainsString('href="'.route('projects.show', $order[1]).'" rel="next"', $first);
        $this->assertStringContainsString('1 / 4', $first);

        $last = $this->get('/karya/undangan-pernikahan-minimalis')->assertOk()->getContent();
        $this->assertStringContainsString('href="'.route('projects.show', $order[2]).'" rel="prev"', $last);
        $this->assertStringNotContainsString('rel="next"', $last);
        $this->assertStringContainsString('href="'.route('portfolio.index').'#karya-desain-grafis"', $last);
    }

    private function addImages(string $slug, int $count): void
    {
        $project = Project::where('slug', $slug)->first();
        foreach (range(1, $count) as $i) {
            ProjectImage::factory()->for($project)->create(['public_watermark_path' => "storage/projects/watermarked/{$slug}-{$i}.jpg", 'alt_text' => "Gambar {$i}", 'sort_order' => $i]);
        }
    }

    public function test_design_gallery_has_one_large_image_and_thumbnails(): void
    {
        $this->addImages('identitas-kedai-kopi-nusantara', 3);

        $html = $this->get('/karya/identitas-kedai-kopi-nusantara')
            ->assertOk()
            ->assertSee('aria-label="Galeri Identitas Kedai Kopi Nusantara"', false)
            ->assertSee(WorkHighlights::DESIGN_SAMPLE)
            ->assertSee('Emblem bundar')           // keunggulan dari ProjectStory
            ->assertSee('Lingkup pekerjaan')
            ->getContent();

        $this->assertSame(3, substr_count($html, ':aria-pressed="shown ==='));
        $this->assertStringNotContainsString('Tampilan website', $html);
    }

    public function test_website_gallery_is_scrolled_not_clicked(): void
    {
        $this->addImages('website-sekolah-tahfidz-cahaya', 3);

        $html = $this->get('/karya/website-sekolah-tahfidz-cahaya')->assertOk()->assertSee('Tampilan website')->getContent();

        $this->assertSame(3, substr_count($html, '<figcaption'));
        $this->assertStringNotContainsString(':aria-pressed="shown ===', $html);
    }

    public function test_work_without_story_or_images_hides_empty_sections(): void
    {
        $this->get('/karya/landing-page-katering-bunda')
            ->assertOk()
            ->assertSee('Tentang karya')
            ->assertSee('Katering Bunda')
            ->assertDontSee('id="galeri"', false)
            ->assertDontSee('Lingkup pekerjaan');
    }

    public function test_real_work_shows_site_link_scope_and_every_module(): void
    {
        $this->seed(LiveWebsiteSeeder::class);

        $this->get('/karya/system-erp')
            ->assertOk()
            ->assertSee('Buka situsnya')
            ->assertSee('Dari catatan harian sampai keputusan')
            ->assertSeeInOrder(['Isi aplikasinya', 'Keuangan', 'Rantai pasok', 'Manufaktur', 'SDM', 'Analisis', 'Pengaturan']);
    }

    public function test_single_project_service_has_no_prev_next(): void
    {
        Project::whereHas('service', fn ($q) => $q->where('slug', 'fotografi'))
            ->where('slug', '!=', 'wisuda-angkatan-2025')->delete();

        $this->get('/karya/wisuda-angkatan-2025')
            ->assertOk()
            ->assertDontSee('rel="prev"', false)
            ->assertDontSee('rel="next"', false)
            ->assertSee('Belum ada karya lain');
    }

    public function test_draft_unknown_or_inactive_service_project_returns_404(): void
    {
        $this->get('/karya/toko-online-rotan')->assertNotFound();      // draft
        $this->get('/karya/tidak-ada')->assertNotFound();

        Service::where('slug', 'fotografi')->update(['is_active' => false]);
        $this->get('/karya/wisuda-angkatan-2025')->assertNotFound();
    }

    public function test_gallery_uses_watermarked_images_never_originals(): void
    {
        $project = Project::where('slug', 'wisuda-angkatan-2025')->first();
        ProjectImage::factory()->for($project)->create([
            'original_private_path' => 'projects/originals/rahasia.jpg',
            'public_watermark_path' => 'storage/projects/watermarked/publik.jpg',
            'alt_text' => 'Wisudawan melempar toga',
        ]);

        $html = $this->get('/karya/wisuda-angkatan-2025')->assertOk()->getContent();

        $this->assertStringContainsString('storage/projects/watermarked/publik.jpg', $html);
        $this->assertStringContainsString('alt="Wisudawan melempar toga"', $html);
        $this->assertStringNotContainsString('rahasia.jpg', $html);
    }

    public function test_project_cards_link_to_detail(): void
    {
        $url = route('projects.show', 'wisuda-angkatan-2025');

        $this->get('/karya')->assertOk()->assertSee('href="'.$url.'"', false);
        $this->get('/layanan/fotografi')->assertOk()->assertSee('href="'.$url.'"', false);

        // Beranda menampilkan empat karya terpilih; masing-masing menuju halaman detailnya
        foreach (\App\Support\WorkHighlights::pick(4) as $work) {
            $this->get('/')->assertOk()->assertSee('href="'.$work['url'].'"', false);
        }
    }
}
