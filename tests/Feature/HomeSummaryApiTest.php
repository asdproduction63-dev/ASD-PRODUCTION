<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeSummaryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_brand_and_active_services_in_order(): void
    {
        $this->seed(ServiceProjectSeeder::class);

        $this->getJson('/api/beranda')
            ->assertOk()
            ->assertJsonPath('data.brand.owner_name', 'Alif Septiandy David')
            ->assertJsonPath('data.brand.brand_name', 'ASD Production')
            ->assertJsonCount(4, 'data.services')
            ->assertJsonPath('data.services.*.slug', ['belajar-yuk', 'desain-grafis', 'pembuatan-website', 'fotografi'])
            ->assertJsonStructure(['data' => ['services' => [['slug', 'name', 'short_description', 'highlights', 'icon_url',
                'featured_projects' => [['title', 'slug', 'client_name', 'year', 'summary', 'cover_image_url']]]]]]);
    }

    public function test_only_published_featured_projects_newest_first_max_three(): void
    {
        $service = Service::factory()->create(['slug' => 'desain']);
        Project::factory()->for($service)->featured()->create(['slug' => 'lama', 'year' => 2020]);
        foreach ([2024, 2025, 2023] as $year) {
            Project::factory()->for($service)->featured()->create(['slug' => "k-$year", 'year' => $year]);
        }
        Project::factory()->for($service)->featured()->draft()->create(['slug' => 'draf', 'year' => 2026]);
        Project::factory()->for($service)->create(['slug' => 'biasa', 'year' => 2026]);

        $this->getJson('/api/beranda')
            ->assertOk()
            ->assertJsonPath('data.services.0.featured_projects.*.slug', ['k-2025', 'k-2024', 'k-2023']);
    }

    public function test_inactive_services_are_hidden(): void
    {
        Service::factory()->create(['slug' => 'aktif']);
        Service::factory()->inactive()->create(['slug' => 'nonaktif']);

        $this->getJson('/api/beranda')
            ->assertOk()
            ->assertJsonPath('data.services.*.slug', ['aktif']);
    }

    public function test_does_not_leak_internal_fields(): void
    {
        $this->seed(ServiceProjectSeeder::class);

        $body = $this->getJson('/api/beranda')->assertOk()->getContent();

        // is_featured boleh tampil: sama dengan lencana "Pilihan" yang terlihat publik.
        foreach (['"id"', '"service_id"', '"status"', 'original_private_path', '"created_at"'] as $field) {
            $this->assertStringNotContainsString($field, $body);
        }
    }

    public function test_is_publicly_cacheable_and_rate_limited(): void
    {
        $response = $this->getJson('/api/beranda')->assertOk();

        $this->assertStringContainsString('public', $response->headers->get('Cache-Control'));
        $this->assertSame('60', $response->headers->get('X-RateLimit-Limit'));
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(ServiceProjectSeeder::class);
        $this->seed(ServiceProjectSeeder::class);

        $this->assertDatabaseCount('services', 4);
        $this->assertDatabaseCount('projects', 14);
    }
}
