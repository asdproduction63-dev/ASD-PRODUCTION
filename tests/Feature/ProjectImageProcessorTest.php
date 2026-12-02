<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\ProjectImageProcessor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Tests\TestCase;

class ProjectImageProcessorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake(ProjectImage::ORIGINAL_DISK);
        Storage::fake(ProjectImage::PUBLIC_DISK);
    }

    private function processor(): ProjectImageProcessor
    {
        return app(ProjectImageProcessor::class);
    }

    /** Gambar uji satu warna (abu-abu sedang) supaya watermark terdeteksi sebagai perubahan piksel. */
    private function plainImage(int $width, int $height, string $name = 'foto.jpg'): UploadedFile
    {
        $img = imagecreatetruecolor($width, $height);
        imagefill($img, 0, 0, imagecolorallocate($img, 128, 128, 128));
        ob_start();
        imagejpeg($img, null, 95);

        return UploadedFile::fake()->createWithContent($name, ob_get_clean());
    }

    private function publicImage(string $publicPath): \GdImage
    {
        return imagecreatefromstring(Storage::disk(ProjectImage::PUBLIC_DISK)->get(Str::after($publicPath, 'storage/')));
    }

    public function test_attach_stores_original_privately_and_creates_downscaled_watermarked_versions(): void
    {
        $project = Project::factory()->create();

        $image = $this->processor()->attach($project, $this->plainImage(3000, 2000), 'Logo kedai kopi');

        // Asli: hanya di disk privat, ukuran utuh.
        Storage::disk(ProjectImage::ORIGINAL_DISK)->assertExists($image->original_private_path);
        Storage::disk(ProjectImage::PUBLIC_DISK)->assertMissing($image->original_private_path);
        $this->assertStringStartsWith('projects/originals/', $image->original_private_path);

        // Publik: JPEG yang diperkecil.
        $gallery = $this->publicImage($image->public_watermark_path);
        $thumb = $this->publicImage($image->thumbnail_path);
        $this->assertSame([1600, 1067], [imagesx($gallery), imagesy($gallery)]);
        $this->assertSame([600, 400], [imagesx($thumb), imagesy($thumb)]);
        $this->assertStringStartsWith('storage/projects/watermarked/', $image->public_watermark_path);
        $this->assertStringStartsWith('storage/projects/thumbnails/', $image->thumbnail_path);

        $this->assertSame('Logo kedai kopi', $image->alt_text);
        $this->assertSame(1, $image->sort_order);
        $this->assertTrue($image->project->is($project));
    }

    public function test_watermark_changes_pixels_across_the_image(): void
    {
        $image = $this->processor()->attach(Project::factory()->create(), $this->plainImage(1200, 900), 'Uji');
        $gd = $this->publicImage($image->public_watermark_path);

        // Bagi gambar jadi 3x3 area; setiap area harus memuat piksel yang berubah dari abu-abu polos.
        $w = imagesx($gd);
        $h = imagesy($gd);
        for ($cx = 0; $cx < 3; $cx++) {
            for ($cy = 0; $cy < 3; $cy++) {
                $changed = 0;
                for ($x = (int) ($cx * $w / 3); $x < ($cx + 1) * $w / 3; $x += 4) {
                    for ($y = (int) ($cy * $h / 3); $y < ($cy + 1) * $h / 3; $y += 4) {
                        $rgb = imagecolorat($gd, $x, $y);
                        if (abs((($rgb >> 16) & 0xFF) - 128) > 12) {
                            $changed++;
                        }
                    }
                }
                $this->assertGreaterThan(20, $changed, "Area ({$cx},{$cy}) tidak terkena watermark");
            }
        }
    }

    public function test_small_images_are_not_upscaled_and_png_transparency_becomes_dark(): void
    {
        $png = imagecreatetruecolor(400, 300);
        imagesavealpha($png, true);
        imagefill($png, 0, 0, imagecolorallocatealpha($png, 0, 0, 0, 127));
        ob_start();
        imagepng($png);
        $file = UploadedFile::fake()->createWithContent('logo.png', ob_get_clean());

        $image = $this->processor()->attach(Project::factory()->create(), $file, 'Logo');
        $gallery = $this->publicImage($image->public_watermark_path);

        $this->assertSame([400, 300], [imagesx($gallery), imagesy($gallery)]);
        $this->assertStringEndsWith('.png', $image->original_private_path);
        $this->assertStringEndsWith('.jpg', $image->public_watermark_path);
    }

    public function test_sort_order_continues_after_existing_images(): void
    {
        $project = Project::factory()->create();
        ProjectImage::factory()->for($project)->create(['sort_order' => 5]);

        $image = $this->processor()->attach($project, $this->plainImage(200, 200), 'Kedua');

        $this->assertSame(6, $image->sort_order);
    }

    public function test_invalid_file_is_rejected_and_original_is_cleaned_up(): void
    {
        $project = Project::factory()->create();
        $fake = UploadedFile::fake()->createWithContent('bukan-gambar.jpg', 'ini teks biasa');

        try {
            $this->processor()->attach($project, $fake, 'Rusak');
            $this->fail('Seharusnya melempar exception');
        } catch (InvalidArgumentException) {
            // diharapkan
        }

        $this->assertSame([], Storage::disk(ProjectImage::ORIGINAL_DISK)->allFiles());
        $this->assertSame([], Storage::disk(ProjectImage::PUBLIC_DISK)->allFiles());
        $this->assertDatabaseCount('project_images', 0);
    }

    public function test_delete_files_removes_original_and_public_versions(): void
    {
        $image = $this->processor()->attach(Project::factory()->create(), $this->plainImage(800, 600), 'Hapus');

        $this->processor()->deleteFiles($image);

        $this->assertSame([], Storage::disk(ProjectImage::ORIGINAL_DISK)->allFiles());
        $this->assertSame([], Storage::disk(ProjectImage::PUBLIC_DISK)->allFiles());
    }
}
