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

    public function test_gallery_groups_published_projects_per_service_in_order(): void
    {
        $this->get('/karya')
            ->assertOk()
            ->assertSee('<title>Portofolio | ASD Production</title>', false)
            ->assertSee('13 karya')
            ->assertSeeInOrder([
                'id="karya-belajar-yuk"', 'Kelas Tahsin Dewasa',
                'id="karya-desain-grafis"', 'Identitas Kedai Kopi Nusantara', 'Undangan Pernikahan Minimalis',
                'id="karya-pembuatan-website"', 'Website Sekolah Tahfidz Cahaya',
                'id="karya-fotografi"', 'Wisuda Angkatan 2025',
            ], false)
            ->assertDontSee('Toko Online Kerajinan Rotan'); // draft
    }

    public function test_featured_projects_come_first_even_if_older(): void
    {
        $service = Service::where('slug', 'fotografi')->first();
        Project::factory()->for($service)->create(['title' => 'Karya Biasa Terbaru', 'slug' => 'karya-biasa-terbaru', 'year' => 2026]);

        $html = $this->get('/karya')->assertOk()->getContent();
        $section = substr($html, strpos($html, 'id="karya-fotografi"'));

        // 3 karya pilihan (2025, 2025, 2024) tampil sebelum karya biasa tahun 2026
        $this->assertLessThan(strpos($section, 'Karya Biasa Terbaru'), strpos($section, 'Potret Keluarga di Sore Hari'));
    }

    public function test_first_featured_card_is_wide_only_when_it_fills_the_grid(): void
    {
        $section = fn (string $html, string $slug) => strstr(substr($html, strpos($html, 'id="karya-'.$slug.'"')), '</section>', true);

        // 3 karya: kartu lebar akan menyisakan baris pincang → tidak dipakai
        $html = $this->get('/karya')->assertOk()->getContent();
        $this->assertStringNotContainsString('md:col-span-2', $section($html, 'fotografi'));

        // 5 karya: 2 + 1 + 3 = dua baris penuh → kartu pilihan pertama dilebarkan
        $service = Service::where('slug', 'fotografi')->first();
        Project::factory()->count(2)->for($service)->create(['year' => 2020]);
        $html = $this->get('/karya')->assertOk()->getContent();
        $this->assertSame(1, substr_count($section($html, 'fotografi'), 'md:col-span-2'));
    }

    public function test_jump_nav_links_to_each_group(): void
    {
        $this->get('/karya')
            ->assertOk()
            ->assertSee('aria-label="Lompat ke layanan"', false)
            ->assertSee('href="#karya-fotografi"', false);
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

    public function test_jump_nav_has_scroll_spy_and_dims_empty_groups(): void
    {
        Project::whereHas('service', fn ($q) => $q->where('slug', 'pembuatan-website'))->delete();

        $html = $this->get('/karya')->assertOk()->getContent();

        $this->assertSame(4, substr_count($html, '" data-galeri-grup class="'));
        $this->assertStringContainsString('@scroll.window.throttle.100ms="spy()"', $html);
        // Grup kosong diredupkan (neutral-400; grup berisi memakai neutral-300) dengan kontras tetap ≥ 4,5:1
        $this->assertMatchesRegularExpression('#href="\#karya-pembuatan-website"[\s\S]*?class="[^"]*text-neutral-400#', $html);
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
