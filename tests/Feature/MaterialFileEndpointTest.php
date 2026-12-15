<?php

namespace Tests\Feature;

use App\Http\Controllers\CourseMaterialController;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\User;
use App\Support\MockParticipant;
use Database\Seeders\DemoParticipantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class MaterialFileEndpointTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-03 10:00:00');
        $this->seed(DemoParticipantSeeder::class);
        $this->actingAs(User::where('email', MockParticipant::participant()['email'])->sole());
        Storage::fake('local');
    }

    private function url(int $id, array $extra = []): string
    {
        return URL::temporarySignedRoute('participant.materials.file', now()->addMinutes(30), ['slug' => 'matematika-smp', 'material' => $id] + $extra);
    }

    public function test_pdf_is_served_inline_with_correct_type_and_private_headers(): void
    {
        Storage::disk('local')->put('materi/matematika-smp/1.pdf', '%PDF-1.4 contoh');

        $response = $this->get($this->url(1))->assertOk();

        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertSame('inline; filename="aljabar-bentuk-dan-operasi.pdf"', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));
        $this->assertSame('noindex, nofollow', $response->headers->get('X-Robots-Tag'));
        $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
    }

    public function test_download_only_when_allowed_and_requested(): void
    {
        Storage::disk('local')->put('materi/matematika-smp/1.pdf', '%PDF-1.4 contoh');
        Storage::disk('local')->put('materi/matematika-smp/2.mp4', str_repeat('v', 100));

        $this->assertStringStartsWith('attachment;', $this->get($this->url(1, ['unduh' => 1]))->headers->get('Content-Disposition'));
        // Materi "hanya dibuka" (video) tetap inline walau ?unduh=1 diminta
        $this->assertStringStartsWith('inline;', $this->get($this->url(2, ['unduh' => 1]))->headers->get('Content-Disposition'));
    }

    public function test_video_supports_range_requests_for_seeking(): void
    {
        Storage::disk('local')->put('materi/matematika-smp/2.mp4', str_repeat('0123456789', 100));

        $response = $this->get($this->url(2), ['Range' => 'bytes=10-19']);

        $response->assertStatus(206);
        $this->assertSame('video/mp4', $response->headers->get('Content-Type'));
        $this->assertSame('bytes 10-19/1000', $response->headers->get('Content-Range'));
        $this->assertSame('bytes', $response->headers->get('Accept-Ranges'));
    }

    public function test_unsafe_stored_paths_are_never_served(): void
    {
        $course = Course::where('slug', 'matematika-smp')->sole();
        Storage::disk('local')->put('rahasia.pdf', '%PDF rahasia');

        foreach (['../.env', 'materi/../rahasia.pdf', 'rahasia.pdf', 'materi/skrip.php', 'materi\\..\\rahasia.pdf'] as $path) {
            $material = CourseMaterial::factory()->for($course)->create(['file_path_private' => $path]);
            $this->get($this->url($material->id))->assertNotFound();
        }
    }

    public function test_safe_path_rules(): void
    {
        $this->assertTrue(CourseMaterialController::isSafePath('materi/matematika-smp/1.pdf'));
        $this->assertTrue(CourseMaterialController::isSafePath('materi/x/rekaman.MP4'));
        $this->assertFalse(CourseMaterialController::isSafePath('materi/../x.pdf'));
        $this->assertFalse(CourseMaterialController::isSafePath('/etc/passwd'));
        $this->assertFalse(CourseMaterialController::isSafePath('materi/x.exe'));
    }

    public function test_tampered_material_id_in_signed_url_is_rejected(): void
    {
        Storage::disk('local')->put('materi/matematika-smp/1.pdf', '%PDF');
        Storage::disk('local')->put('materi/matematika-smp/3.pdf', '%PDF');

        $tampered = str_replace('/materi/1/berkas', '/materi/3/berkas', $this->url(1));
        $this->get($tampered)->assertForbidden();
    }
}
