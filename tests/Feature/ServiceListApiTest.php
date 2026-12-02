<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceListApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_lists_active_services_in_order_with_published_project_count(): void
    {
        $this->getJson('/api/layanan')
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=300, public')
            ->assertJsonCount(4, 'data')
            ->assertJsonPath('data.*.slug', ['belajar-yuk', 'desain-grafis', 'pembuatan-website', 'fotografi'])
            ->assertJsonPath('data.1.projects_count', 4) // draft "toko-online-rotan" tidak dihitung
            ->assertJsonPath('data.0.tags', ['Kelas online', 'Private ke rumah'])
            ->assertJsonPath('data.3.url', route('services.show', 'fotografi'))
            ->assertJsonStructure(['data' => [['slug', 'name', 'short_description', 'highlights', 'tags', 'icon_url', 'projects_count', 'url']]]);
    }

    public function test_hides_inactive_services_and_internal_fields(): void
    {
        Service::where('slug', 'fotografi')->update(['is_active' => false]);

        $json = $this->getJson('/api/layanan')->assertOk()->assertJsonCount(3, 'data')->json('data.0');

        foreach (['id', 'is_active', 'sort_order', 'page_content', 'created_at'] as $hidden) {
            $this->assertArrayNotHasKey($hidden, $json);
        }
    }

    public function test_service_without_projects_reports_zero(): void
    {
        Project::whereHas('service', fn ($q) => $q->where('slug', 'fotografi'))->delete();

        $this->getJson('/api/layanan')->assertOk()->assertJsonPath('data.3.projects_count', 0);
    }

    public function test_is_rate_limited(): void
    {
        $this->getJson('/api/layanan')->assertHeader('X-RateLimit-Limit', 60);
    }
}
