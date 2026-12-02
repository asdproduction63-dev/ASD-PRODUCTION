<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceProjectsApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_lists_published_projects_in_gallery_order_with_pagination_meta(): void
    {
        $expected = Service::where('slug', 'desain-grafis')->first()
            ->projects()->published()->galleryOrder()->pluck('slug')->all();

        $this->getJson('/api/layanan/desain-grafis/karya')
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=300, public')
            ->assertJsonPath('data.*.slug', $expected)
            ->assertJsonPath('service.slug', 'desain-grafis')
            ->assertJsonPath('meta.total', 4) // draft tidak dihitung
            ->assertJsonPath('meta.per_page', 9)
            ->assertJsonPath('data.0.url', route('projects.show', $expected[0]))
            ->assertJsonStructure(['data' => [['title', 'slug', 'client_name', 'year', 'summary', 'cover_image_url', 'is_featured', 'url']], 'links', 'meta']);
    }

    public function test_paginates_and_keeps_query_string(): void
    {
        $service = Service::where('slug', 'fotografi')->first();
        Project::factory()->count(5)->for($service)->create(['year' => 2020]);

        $this->getJson('/api/layanan/fotografi/karya?per_page=3&page=2')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.last_page', 3)
            ->assertJsonPath('links.next', fn (string $url) => str_contains($url, 'per_page=3') && str_contains($url, 'page=3'));
    }

    public function test_filters_by_featured_and_year(): void
    {
        $this->getJson('/api/layanan/desain-grafis/karya?featured=1')
            ->assertOk()
            ->assertJsonPath('data.*.is_featured', [true, true, true]);

        $years = $this->getJson('/api/layanan/desain-grafis/karya?year=2025')->assertOk()->json('data.*.year');
        $this->assertNotEmpty($years);
        $this->assertSame([2025], array_values(array_unique($years)));
    }

    public function test_rejects_invalid_query(): void
    {
        $this->getJson('/api/layanan/fotografi/karya?per_page=500')->assertUnprocessable()->assertJsonValidationErrors('per_page');
        $this->getJson('/api/layanan/fotografi/karya?year=abc')->assertUnprocessable()->assertJsonValidationErrors('year');
    }

    public function test_empty_service_returns_empty_list(): void
    {
        Project::whereHas('service', fn ($q) => $q->where('slug', 'fotografi'))->delete();

        $this->getJson('/api/layanan/fotografi/karya')->assertOk()->assertJsonCount(0, 'data')->assertJsonPath('meta.total', 0);
    }

    public function test_unknown_or_inactive_service_returns_404(): void
    {
        $this->getJson('/api/layanan/tidak-ada/karya')->assertNotFound();

        Service::where('slug', 'fotografi')->update(['is_active' => false]);
        $this->getJson('/api/layanan/fotografi/karya')->assertNotFound();
    }
}
