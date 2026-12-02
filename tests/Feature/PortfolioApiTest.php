<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_groups_published_projects_per_active_service_in_order(): void
    {
        $expectedDesain = Service::where('slug', 'desain-grafis')->first()
            ->projects()->published()->galleryOrder()->pluck('slug')->all();

        $response = $this->getJson('/api/karya')
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=300, public')
            ->assertJsonPath('meta.total', 13) // 14 contoh, 1 draft
            ->assertJsonPath('data.*.service.slug', ['belajar-yuk', 'desain-grafis', 'pembuatan-website', 'fotografi'])
            ->assertJsonPath('data.1.projects.*.slug', $expectedDesain)
            ->assertJsonPath('data.1.projects_count', count($expectedDesain))
            ->assertJsonStructure(['data' => [['service' => ['slug', 'name', 'short_description', 'icon_url', 'url'], 'projects_count', 'projects']], 'meta' => ['total']]);

        $this->assertStringNotContainsString('toko-online-rotan', $response->getContent());
        $this->assertStringNotContainsString('"status"', $response->getContent());
    }

    public function test_filter_by_service_and_featured(): void
    {
        $this->getJson('/api/karya?layanan=fotografi')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.service.slug', 'fotografi');

        $featured = $this->getJson('/api/karya?featured=1')->assertOk()->json('data.*.projects.*.is_featured');
        $this->assertNotContains(false, $featured);
        $this->assertNotContains('undangan-pernikahan-minimalis', $this->getJson('/api/karya?featured=1')->json('data.1.projects.*.slug'));
    }

    public function test_empty_group_is_kept_and_inactive_service_is_hidden(): void
    {
        Project::whereHas('service', fn ($q) => $q->where('slug', 'pembuatan-website'))->delete();
        Service::where('slug', 'fotografi')->update(['is_active' => false]);

        $this->getJson('/api/karya')
            ->assertOk()
            ->assertJsonPath('data.*.service.slug', ['belajar-yuk', 'desain-grafis', 'pembuatan-website'])
            ->assertJsonPath('data.2.projects', [])
            ->assertJsonPath('data.2.projects_count', 0);
    }

    public function test_unknown_or_inactive_service_filter_returns_404(): void
    {
        $this->getJson('/api/karya?layanan=tidak-ada')->assertNotFound();

        Service::where('slug', 'fotografi')->update(['is_active' => false]);
        $this->getJson('/api/karya?layanan=fotografi')->assertNotFound();
    }
}
