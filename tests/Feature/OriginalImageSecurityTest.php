<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\ProjectImageProcessor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OriginalImageSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_private_disk_has_no_download_or_upload_route(): void
    {
        $this->assertFalse(config('filesystems.disks.'.ProjectImage::ORIGINAL_DISK.'.serve'));
        $this->assertFalse(Route::has('storage.local'));
        $this->assertFalse(Route::has('storage.local.upload'));
    }

    public function test_original_cannot_be_fetched_over_http_but_public_version_is_listed_correctly(): void
    {
        Storage::fake(ProjectImage::ORIGINAL_DISK);
        Storage::fake(ProjectImage::PUBLIC_DISK);

        $img = imagecreatetruecolor(300, 200);
        ob_start();
        imagejpeg($img);
        $file = UploadedFile::fake()->createWithContent('asli.jpg', ob_get_clean());

        $project = Project::factory()->create(['status' => Project::STATUS_PUBLISHED]);
        $image = app(ProjectImageProcessor::class)->attach($project, $file, 'Contoh');

        // Path asli tidak bisa ditebak menjadi URL yang hidup.
        $this->get('/storage/'.$image->original_private_path)->assertNotFound();
        $this->get('/'.$image->original_private_path)->assertNotFound();

        // Halaman & API hanya menyebut versi publik.
        $html = $this->get(route('projects.show', $project))->assertOk()->getContent();
        $json = $this->getJson(route('api.projects.show', $project))->assertOk()->getContent();
        foreach ([$html, $json] as $body) {
            $this->assertStringNotContainsString($image->original_private_path, $body);
            $this->assertStringNotContainsString('projects/originals', $body);
        }
        $this->assertStringContainsString($image->public_watermark_path, $html);
    }

    public function test_temporary_urls_for_originals_are_not_available(): void
    {
        $this->expectException(\RuntimeException::class);

        Storage::disk(ProjectImage::ORIGINAL_DISK)->temporaryUrl('projects/originals/x.jpg', now()->addMinute());
    }

    public function test_htaccess_blocks_scripts_in_public_storage(): void
    {
        $htaccess = file_get_contents(public_path('.htaccess'));

        $this->assertStringContainsString('RewriteRule ^storage/.*\.(php', $htaccess);
        $this->assertStringContainsString('Options -MultiViews -Indexes', $htaccess);
    }
}
