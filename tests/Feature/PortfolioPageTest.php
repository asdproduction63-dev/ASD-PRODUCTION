<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_gallery_lists_published_projects_in_service_order(): void
    {
        $this->get('/karya')
            ->assertOk()
            ->assertSee('<title>Portofolio | ASD Production</title>', false)
            ->assertSee('>13</span> karya', false)
            ->assertSeeInOrder([
                'data-karya="belajar-yuk"', 'Kelas Tahsin Dewasa',
                'data-karya="desain-grafis"', 'Identitas Kedai Kopi Nusantara', 'Undangan Pernikahan Minimalis',
                'data-karya="pembuatan-website"', 'Website Sekolah Tahfidz Cahaya',
                'data-karya="fotografi"', 'Wisuda Angkatan 2025',
            ], false)
            ->assertDontSee('Toko Online Kerajinan Rotan'); // draft
    }

    public function test_featured_projects_come_first_even_if_older(): void
    {
        $service = Service::where('slug', 'fotografi')->first();
        Project::factory()->for($service)->create(['title' => 'Karya Biasa Terbaru', 'slug' => 'karya-biasa-terbaru', 'year' => 2026]);

        $html = $this->get('/karya')->assertOk()->getContent();
        $section = substr($html, strpos($html, 'data-karya="fotografi"'));

        // 3 karya pilihan (2025, 2025, 2024) tampil sebelum karya biasa tahun 2026
        $this->assertLessThan(strpos($section, 'Karya Biasa Terbaru'), strpos($section, 'Potret Keluarga di Sore Hari'));
    }

    public function test_works_with_images_come_before_works_without(): void
    {
        $service = Service::where('slug', 'fotografi')->first();
        Project::factory()->for($service)->create(['title' => 'Karya Bergambar', 'slug' => 'karya-bergambar', 'cover_image_path' => 'images/projects/fotografi-ai/batik-1.jpg']);

        $html = $this->get('/karya')->assertOk()->getContent();

        $this->assertLessThan(strpos($html, 'Kelas Tahsin Dewasa'), strpos($html, 'Karya Bergambar'));
        // Semua kartu berukuran sama
        $this->assertStringNotContainsString('col-span-2', $html);
    }

    public function test_filter_has_a_button_and_anchor_for_each_service(): void
    {
        $html = $this->get('/karya')->assertOk()->assertSee('aria-label="Saring karya"', false)->getContent();

        // Tautan lama /karya#karya-{slug} tetap berujung di tombolnya
        foreach (['belajar-yuk', 'desain-grafis', 'pembuatan-website', 'fotografi'] as $slug) {
            $this->assertStringContainsString('id="karya-'.$slug.'"', $html);
        }
        $this->assertSame(5, substr_count($html, ':aria-pressed="filter ===')); // Semua + 4 layanan
    }

    public function test_inactive_services_are_hidden_and_empty_group_shows_empty_state(): void
    {
        Service::where('slug', 'fotografi')->update(['is_active' => false]);
        Project::whereHas('service', fn ($q) => $q->where('slug', 'pembuatan-website'))->delete();

        $this->get('/karya')
            ->assertOk()
            ->assertDontSee('id="karya-fotografi"', false)
            ->assertSee('Karya Pembuatan Website segera hadir');
    }

    public function test_empty_service_keeps_its_filter_and_links_to_the_service(): void
    {
        Project::whereHas('service', fn ($q) => $q->where('slug', 'pembuatan-website'))->delete();

        $html = $this->get('/karya')->assertOk()->getContent();

        $this->assertStringContainsString('id="karya-pembuatan-website"', $html);
        $this->assertStringNotContainsString('data-karya="pembuatan-website"', $html);
        $this->assertStringContainsString('Tentang Pembuatan Website', $html);
    }

    public function test_empty_portfolio_page(): void
    {
        Project::query()->delete();

        $this->get('/karya')
            ->assertOk()
            ->assertSee('Portofolio sedang disiapkan');
    }

    public function test_header_karya_link_points_to_gallery(): void
    {
        $this->get('/')->assertOk()->assertSee('href="'.route('portfolio.index').'"', false);
    }
}
