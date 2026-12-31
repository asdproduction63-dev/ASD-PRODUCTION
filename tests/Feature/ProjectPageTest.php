<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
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

    public function test_detail_gallery_is_swipeable_on_mobile_with_counter(): void
    {
        $this->get('/karya/identitas-kedai-kopi-nusantara')
            ->assertOk()
            ->assertSee('snap-x snap-mandatory', false)
            ->assertSee('aria-label="Galeri Identitas Kedai Kopi Nusantara"', false)
            ->assertSee('/ 3', false);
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
