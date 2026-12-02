<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceDetailApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_returns_service_content_contact_and_published_projects_in_gallery_order(): void
    {
        $expectedOrder = Service::where('slug', 'desain-grafis')->first()
            ->projects()->published()->galleryOrder()->pluck('slug')->all();

        $response = $this->getJson('/api/layanan/desain-grafis')
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=300, public')
            ->assertJsonPath('data.name', 'Desain Grafis')
            ->assertJsonPath('data.projects.*.slug', $expectedOrder)
            ->assertJsonStructure(['data' => [
                'slug', 'name', 'short_description', 'description', 'highlights', 'icon_url', 'url',
                'tags', 'audience', 'deliverables', 'paths', 'process' => [['title', 'text']], 'faqs' => [['q', 'a']],
                'contact' => ['whatsapp_url', 'email'], 'projects',
            ]]);

        $this->assertNotContains('toko-online-rotan', $response->json('data.projects.*.slug')); // draft
        $this->assertStringStartsWith('https://wa.me/', $response->json('data.contact.whatsapp_url'));
    }

    public function test_belajar_yuk_paths_have_whatsapp_links_without_raw_templates(): void
    {
        $paths = $this->getJson('/api/layanan/belajar-yuk')->assertOk()->json('data.paths');

        $this->assertSame(['online', 'private'], array_column($paths, 'key'));
        foreach ($paths as $path) {
            $this->assertStringStartsWith('https://wa.me/', $path['whatsapp_url']);
            $this->assertArrayNotHasKey('whatsapp', $path);
        }
        $this->assertStringContainsString(rawurlencode('Nama siswa:'), $paths[1]['whatsapp_url']);
    }

    public function test_does_not_expose_internal_fields(): void
    {
        $data = $this->getJson('/api/layanan/fotografi')->assertOk()->json('data');

        foreach (['id', 'is_active', 'sort_order', 'page_content'] as $hidden) {
            $this->assertArrayNotHasKey($hidden, $data);
        }
        $this->assertArrayNotHasKey('status', $data['projects'][0]);
    }

    public function test_unknown_or_inactive_service_returns_404(): void
    {
        $this->getJson('/api/layanan/tidak-ada')->assertNotFound();

        Service::where('slug', 'fotografi')->update(['is_active' => false]);
        $this->getJson('/api/layanan/fotografi')->assertNotFound();
    }
}
