<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProtectedImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_cards_have_watermark_overlay_and_descriptive_alt(): void
    {
        $html = $this->get('/karya')->assertOk()->getContent();

        $this->assertSame(13, substr_count($html, 'class="watermark-overlay'));
        $this->assertStringContainsString('aria-label="Wisuda Angkatan 2025 — karya Fotografi oleh ASD Production"', $html);
        $this->assertStringContainsString('@contextmenu.prevent', $html);
    }

    public function test_real_cover_renders_lazy_img_with_alt_and_never_the_private_original(): void
    {
        $service = Service::where('slug', 'fotografi')->first();
        Project::factory()->for($service)->create([
            'title' => 'Sesi Studio Produk',
            'slug' => 'sesi-studio-produk',
            'cover_image_path' => 'storage/projects/thumbnails/sesi-studio-produk.jpg',
        ]);

        $html = $this->get('/layanan/fotografi')->assertOk()->getContent();

        $this->assertMatchesRegularExpression(
            '#<img src="[^"]*storage/projects/thumbnails/sesi-studio-produk\.jpg" alt="Sesi Studio Produk — karya Fotografi oleh ASD Production"[\s\S]*?loading="lazy"[\s\S]*?draggable="false"#',
            $html,
        );
        $this->assertStringNotContainsString('originals/', $html);
    }
}
