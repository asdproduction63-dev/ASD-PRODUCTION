<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GallerySortApiTest extends TestCase
{
    use RefreshDatabase;

    private Service $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = Service::factory()->create(['slug' => 'uji']);

        $make = fn (string $slug, ?int $year, bool $featured) => Project::factory()->for($this->service)->create([
            'slug' => $slug, 'year' => $year, 'is_featured' => $featured, 'status' => Project::STATUS_PUBLISHED,
        ]);

        $make('biasa-2026', 2026, false);
        $make('pilihan-2022', 2022, true);
        $make('tanpa-tahun-pilihan', null, true);
        $make('pilihan-2024', 2024, true);
        $make('biasa-2020', 2020, false);
        $make('tanpa-tahun-biasa', null, false);
    }

    public function test_default_puts_featured_first_then_newest_with_undated_last_in_each_group(): void
    {
        $expected = ['pilihan-2024', 'pilihan-2022', 'tanpa-tahun-pilihan', 'biasa-2026', 'biasa-2020', 'tanpa-tahun-biasa'];

        $this->getJson('/api/layanan/uji/karya')
            ->assertOk()
            ->assertJsonPath('sort', 'unggulan')
            ->assertJsonPath('data.*.slug', $expected);
        $this->getJson('/api/karya?layanan=uji')
            ->assertJsonPath('meta.sort', 'unggulan')
            ->assertJsonPath('data.0.projects.*.slug', $expected);
    }

    public function test_newest_ignores_featured_flag(): void
    {
        $this->getJson('/api/layanan/uji/karya?sort=terbaru')
            ->assertOk()
            ->assertJsonPath('data.*.slug', ['biasa-2026', 'pilihan-2024', 'pilihan-2022', 'biasa-2020', 'tanpa-tahun-biasa', 'tanpa-tahun-pilihan']);
    }

    public function test_oldest_keeps_undated_last(): void
    {
        $this->getJson('/api/karya?layanan=uji&sort=terlama')
            ->assertOk()
            ->assertJsonPath('data.0.projects.*.slug', ['biasa-2020', 'pilihan-2022', 'pilihan-2024', 'biasa-2026', 'tanpa-tahun-pilihan', 'tanpa-tahun-biasa']);
    }

    public function test_sort_is_kept_across_pages(): void
    {
        $this->getJson('/api/layanan/uji/karya?sort=terbaru&per_page=4')
            ->assertJsonPath('links.next', fn (string $url) => str_contains($url, 'sort=terbaru'));

        $this->getJson('/api/layanan/uji/karya?sort=terbaru&per_page=4&page=2')
            ->assertJsonPath('data.*.slug', ['tanpa-tahun-biasa', 'tanpa-tahun-pilihan']);
    }

    public function test_unknown_sort_is_rejected(): void
    {
        $this->getJson('/api/layanan/uji/karya?sort=acak')->assertUnprocessable()->assertJsonValidationErrors('sort');
        $this->getJson('/api/karya?sort=acak')->assertUnprocessable()->assertJsonValidationErrors('sort');
    }

    public function test_web_gallery_and_api_use_the_same_default_order(): void
    {
        $api = $this->getJson('/api/layanan/uji/karya')->json('data.*.title');
        $html = $this->get('/karya')->assertOk()->getContent();

        $this->assertSeeInOrderHtml($api, $html);
    }

    private function assertSeeInOrderHtml(array $titles, string $html): void
    {
        $offset = 0;
        foreach ($titles as $title) {
            $pos = strpos($html, e($title), $offset);
            $this->assertNotFalse($pos, "Judul {$title} tidak ditemukan berurutan");
            $offset = $pos + 1;
        }
    }
}
