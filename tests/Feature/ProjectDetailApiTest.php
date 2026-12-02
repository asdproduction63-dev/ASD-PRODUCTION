<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectDetailApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    private function desainOrder(): array
    {
        return Service::where('slug', 'desain-grafis')->first()
            ->projects()->published()->galleryOrder()->pluck('slug')->all();
    }

    public function test_returns_detail_contact_navigation_and_related(): void
    {
        $order = $this->desainOrder();

        $this->getJson('/api/karya/'.$order[1])
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=300, public')
            ->assertJsonPath('data.slug', $order[1])
            ->assertJsonPath('data.service.slug', 'desain-grafis')
            ->assertJsonPath('data.navigation.position', 2)
            ->assertJsonPath('data.navigation.total', 4)
            ->assertJsonPath('data.navigation.previous.slug', $order[0])
            ->assertJsonPath('data.navigation.next.slug', $order[2])
            ->assertJsonPath('data.related.*.slug', [$order[0], $order[2], $order[3]])
            ->assertJsonStructure(['data' => [
                'title', 'slug', 'client_name', 'year', 'summary', 'description', 'cover_image_url', 'is_featured', 'url',
                'service' => ['slug', 'name', 'url'], 'gallery', 'contact' => ['whatsapp_url', 'email_url'],
                'navigation' => ['position', 'total', 'previous', 'next'], 'related',
            ]]);
    }

    public function test_first_and_last_have_no_previous_or_next(): void
    {
        $order = $this->desainOrder();

        $this->getJson('/api/karya/'.$order[0])->assertOk()->assertJsonPath('data.navigation.previous', null);
        $this->getJson('/api/karya/'.end($order))->assertOk()->assertJsonPath('data.navigation.next', null);
    }

    public function test_web_page_and_api_agree_on_navigation(): void
    {
        $order = $this->desainOrder();
        $api = $this->getJson('/api/karya/'.$order[2])->json('data.navigation');
        $html = $this->get('/karya/'.$order[2])->getContent();

        $this->assertStringContainsString('href="'.$api['previous']['url'].'" rel="prev"', $html);
        $this->assertStringContainsString('href="'.$api['next']['url'].'" rel="next"', $html);
    }

    public function test_gallery_exposes_only_watermarked_versions(): void
    {
        $project = Project::where('slug', 'wisuda-angkatan-2025')->first();
        ProjectImage::factory()->for($project)->create([
            'original_private_path' => 'projects/originals/rahasia.jpg',
            'public_watermark_path' => 'storage/projects/watermarked/publik.jpg',
            'thumbnail_path' => 'storage/projects/thumbnails/kecil.jpg',
            'alt_text' => 'Wisudawan melempar toga',
        ]);

        $response = $this->getJson('/api/karya/wisuda-angkatan-2025')
            ->assertOk()
            ->assertJsonPath('data.gallery.0.url', asset('storage/projects/watermarked/publik.jpg'))
            ->assertJsonPath('data.gallery.0.thumbnail_url', asset('storage/projects/thumbnails/kecil.jpg'))
            ->assertJsonPath('data.gallery.0.alt', 'Wisudawan melempar toga');

        $this->assertStringNotContainsString('rahasia', $response->getContent());
        $this->assertStringNotContainsString('original', $response->getContent());
    }

    public function test_project_without_images_has_empty_gallery_or_cover(): void
    {
        $this->getJson('/api/karya/wisuda-angkatan-2025')->assertOk()->assertJsonPath('data.gallery', []);

        Project::where('slug', 'wisuda-angkatan-2025')->update(['cover_image_path' => 'storage/projects/thumbnails/sampul.jpg']);
        $this->getJson('/api/karya/wisuda-angkatan-2025')
            ->assertOk()
            ->assertJsonPath('data.gallery.0.url', asset('storage/projects/thumbnails/sampul.jpg'));
    }

    public function test_draft_unknown_or_inactive_service_returns_404(): void
    {
        $this->getJson('/api/karya/toko-online-rotan')->assertNotFound();
        $this->getJson('/api/karya/tidak-ada')->assertNotFound();

        Service::where('slug', 'fotografi')->update(['is_active' => false]);
        $this->getJson('/api/karya/wisuda-angkatan-2025')->assertNotFound();
    }
}
