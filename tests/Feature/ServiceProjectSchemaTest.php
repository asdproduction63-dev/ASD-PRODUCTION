<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceProjectSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_tables_have_all_prd_columns(): void
    {
        $columns = [
            'services' => ['id', 'slug', 'name', 'short_description', 'description', 'icon_path', 'highlights', 'page_content', 'sort_order', 'is_active', 'created_at', 'updated_at'],
            'projects' => ['id', 'service_id', 'title', 'slug', 'client_name', 'year', 'summary', 'description', 'cover_image_path', 'is_featured', 'status', 'created_at', 'updated_at'],
            'project_images' => ['id', 'project_id', 'original_private_path', 'public_watermark_path', 'thumbnail_path', 'alt_text', 'sort_order', 'created_at'],
        ];

        foreach ($columns as $table => $expected) {
            $this->assertTrue(\Illuminate\Support\Facades\Schema::hasColumns($table, $expected), "Kolom {$table} tidak lengkap");
        }
    }

    public function test_original_images_disk_is_not_publicly_served(): void
    {
        $original = config('filesystems.disks.'.ProjectImage::ORIGINAL_DISK);
        $public = config('filesystems.disks.'.ProjectImage::PUBLIC_DISK);

        $this->assertNotSame($original['root'], $public['root']);
        $this->assertArrayNotHasKey('url', $original);
        $this->assertNotSame('public', $original['visibility'] ?? null);
        $this->assertStringNotContainsString(realpath(public_path()) ?: public_path(), $original['root']);
    }

    public function test_active_scope_hides_inactive_and_orders_by_sort_order(): void
    {
        Service::factory()->create(['slug' => 'b', 'sort_order' => 2]);
        Service::factory()->create(['slug' => 'a', 'sort_order' => 1]);
        Service::factory()->inactive()->create(['slug' => 'off', 'sort_order' => 0]);

        $this->assertSame(['a', 'b'], Service::active()->pluck('slug')->all());
    }

    public function test_highlights_are_stored_as_array(): void
    {
        $service = Service::factory()->create(['highlights' => ['Logo', 'Poster']]);

        $this->assertSame(['Logo', 'Poster'], $service->fresh()->highlights);
    }

    public function test_page_content_is_stored_as_json_and_normalized_with_defaults(): void
    {
        $service = Service::factory()->create(['page_content' => [
            'tags' => ['Studio'],
            'faqs' => [['q' => 'Tanya?', 'a' => 'Jawab.']],
            'audience' => 'bukan list', // tidak valid → kosong
        ]]);

        $content = $service->fresh()->pageContent();

        $this->assertSame(Service::PAGE_CONTENT_KEYS, array_keys($content));
        $this->assertSame(['Studio'], $content['tags']);
        $this->assertSame([['q' => 'Tanya?', 'a' => 'Jawab.']], $content['faqs']);
        $this->assertSame([], $content['audience']);
        $this->assertSame(Service::defaultProcess(), $content['process']);
    }

    public function test_service_without_page_content_still_has_complete_structure(): void
    {
        $content = Service::factory()->create(['page_content' => null])->pageContent();

        $this->assertSame([], $content['paths']);
        $this->assertCount(4, $content['process']);
    }

    public function test_seeder_fills_page_content_for_every_service(): void
    {
        $this->seed(\Database\Seeders\ServiceProjectSeeder::class);

        foreach (Service::all() as $service) {
            $this->assertNotEmpty($service->pageContent()['faqs'], $service->slug);
        }
        $paths = Service::where('slug', 'belajar-yuk')->first()->pageContent()['paths'];
        $this->assertSame(['online', 'private'], array_column($paths, 'key'));
    }

    public function test_project_belongs_to_service_and_scopes_filter_correctly(): void
    {
        $service = Service::factory()->create();
        $shown = Project::factory()->for($service)->featured()->create();
        Project::factory()->for($service)->featured()->draft()->create();
        Project::factory()->for($service)->create(); // terbit, bukan pilihan

        $featured = $service->projects()->published()->featured()->get();

        $this->assertCount(1, $featured);
        $this->assertTrue($featured->first()->is($shown));
        $this->assertTrue($shown->service->is($service));
    }

    public function test_new_project_defaults_to_draft_and_not_featured(): void
    {
        $project = Project::create([
            'service_id' => Service::factory()->create()->id,
            'title' => 'Karya Baru',
            'slug' => 'karya-baru',
            'summary' => 'Ringkasan karya baru.',
        ])->fresh();

        $this->assertSame(Project::STATUS_DRAFT, $project->status);
        $this->assertFalse($project->is_featured);
    }

    public function test_project_slug_is_unique(): void
    {
        Project::factory()->create(['slug' => 'sama']);

        $this->expectException(QueryException::class);
        Project::factory()->create(['slug' => 'sama']);
    }

    public function test_service_with_projects_cannot_be_deleted(): void
    {
        $project = Project::factory()->create();

        $this->expectException(QueryException::class);
        $project->service->delete();
    }

    public function test_images_are_ordered_deleted_with_project_and_hide_original_path(): void
    {
        $project = Project::factory()->create();
        $second = ProjectImage::factory()->for($project)->create(['sort_order' => 2]);
        $first = ProjectImage::factory()->for($project)->create(['sort_order' => 1]);

        $this->assertSame([$first->id, $second->id], $project->images->pluck('id')->all());
        $this->assertArrayNotHasKey('original_private_path', $first->toArray());

        $project->delete();
        $this->assertDatabaseCount('project_images', 0);
    }
}
