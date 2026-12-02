<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Satu aturan untuk semua API publik: hanya karya TERBIT dari layanan AKTIF yang boleh muncul.
 */
class PublicationFilterApiTest extends TestCase
{
    use RefreshDatabase;

    private const LIST_ENDPOINTS = [
        '/api/beranda',
        '/api/layanan',
        '/api/layanan/desain-grafis',
        '/api/layanan/desain-grafis/karya?per_page=24',
        '/api/karya',
        '/api/karya/identitas-kedai-kopi-nusantara',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);

        $desain = Service::where('slug', 'desain-grafis')->first();
        // Draft yang "menggoda": pilihan, terbaru → akan tampil paling depan kalau filter bocor.
        Project::factory()->for($desain)->featured()->draft()->create([
            'title' => 'Rahasia Draft Unggulan', 'slug' => 'rahasia-draft-unggulan', 'year' => 2030,
        ]);
    }

    public function test_draft_never_appears_in_any_endpoint(): void
    {
        foreach (self::LIST_ENDPOINTS as $url) {
            $body = $this->getJson($url)->assertOk()->getContent();

            $this->assertStringNotContainsString('rahasia-draft-unggulan', $body, $url);
            $this->assertStringNotContainsString('toko-online-rotan', $body, $url);
        }

        $this->getJson('/api/karya/rahasia-draft-unggulan')->assertNotFound();
    }

    public function test_draft_is_not_counted(): void
    {
        $this->getJson('/api/layanan')->assertJsonPath('data.1.projects_count', 4);
        $this->getJson('/api/karya')->assertJsonPath('meta.total', 13);
        $this->getJson('/api/layanan/desain-grafis/karya')->assertJsonPath('meta.total', 4);
    }

    public function test_draft_is_not_a_navigation_neighbour_or_related(): void
    {
        $data = $this->getJson('/api/karya/identitas-kedai-kopi-nusantara')->assertOk()->json('data');

        $this->assertSame(4, $data['navigation']['total']);
        $this->assertNotSame('rahasia-draft-unggulan', $data['navigation']['previous']['slug'] ?? null);
        $this->assertNotContains('rahasia-draft-unggulan', array_column($data['related'], 'slug'));
    }

    public function test_publishing_makes_it_appear_and_unpublishing_hides_it_again(): void
    {
        $project = Project::where('slug', 'rahasia-draft-unggulan')->first();

        $project->update(['status' => Project::STATUS_PUBLISHED]);
        $this->getJson('/api/karya/rahasia-draft-unggulan')->assertOk();
        $this->getJson('/api/layanan/desain-grafis/karya')->assertJsonPath('data.0.slug', 'rahasia-draft-unggulan');

        $project->update(['status' => Project::STATUS_DRAFT]);
        $this->getJson('/api/karya/rahasia-draft-unggulan')->assertNotFound();
    }

    public function test_projects_of_inactive_service_are_hidden_everywhere(): void
    {
        Service::where('slug', 'desain-grafis')->update(['is_active' => false]);

        foreach (['/api/beranda', '/api/layanan', '/api/karya'] as $url) {
            $this->assertStringNotContainsString('identitas-kedai-kopi-nusantara', $this->getJson($url)->getContent(), $url);
        }
        $this->getJson('/api/karya/identitas-kedai-kopi-nusantara')->assertNotFound();
        $this->getJson('/api/layanan/desain-grafis/karya')->assertNotFound();
    }

    public function test_publicly_visible_scope_matches_model_check(): void
    {
        Service::where('slug', 'fotografi')->update(['is_active' => false]);

        $visible = Project::publiclyVisible()->pluck('slug')->sort()->values()->all();
        $checked = Project::with('service')->get()->filter->isPubliclyVisible()->pluck('slug')->sort()->values()->all();

        $this->assertSame($checked, $visible);
        $this->assertNotContains('rahasia-draft-unggulan', $visible);
        $this->assertNotContains('wisuda-angkatan-2025', $visible);
        $this->assertCount(10, $visible); // 13 terbit − 3 fotografi
    }
}
