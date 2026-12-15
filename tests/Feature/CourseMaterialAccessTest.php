<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class CourseMaterialAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-03 10:00:00');
        $this->seed(\Database\Seeders\DemoParticipantSeeder::class);
        $this->actingAs(\App\Models\User::where('email', \App\Support\MockParticipant::participant()['email'])->sole());
    }
    private function fileUrl(string $slug, int $id, array $extra = []): string
    {
        return URL::temporarySignedRoute('participant.materials.file', now()->addMinutes(30), ['slug' => $slug, 'material' => $id] + $extra);
    }

    public function test_active_participant_sees_materials_with_signed_links_only(): void
    {
        $html = $this->get('/belajar-yuk/kelas-saya/matematika-smp/materi')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Aljabar: bentuk dan operasi')
            ->assertSee('berlaku 30 menit')
            ->assertSeeInOrder(['Jadwal', 'Selasa &amp; Jumat, 18.30 WIB', 'Materi', '3 materi', 'Akses sampai', '31 Januari 2027'], false)
            ->assertSeeInOrder(['Aljabar: bentuk dan operasi', 'Persamaan linear satu variabel', 'Latihan soal ulangan bab 1'])
            ->getContent();

        $this->assertStringContainsString('no-store', $this->get('/belajar-yuk/kelas-saya/matematika-smp/materi')->headers->get('Cache-Control'));
        $this->assertStringContainsString('href="'.route('participant.materials.show', ['slug' => 'matematika-smp', 'material' => 1]).'"', $html);
        // Lokasi file privat tidak pernah bocor ke HTML
        $this->assertStringNotContainsString('materi/matematika-smp/1.pdf', $html);
        $this->assertStringNotContainsString('app/private', $html);
    }

    public function test_expired_participant_is_refused_with_renew_link(): void
    {
        $this->get('/belajar-yuk/kelas-saya/tajwid-remaja/materi')
            ->assertForbidden()
            ->assertSee('Akses kelas sudah berakhir')
            ->assertSee('https://wa.me/6287716873163?text=', false)
            ->assertDontSee('Hukum nun mati dan tanwin');
    }

    public function test_class_not_enrolled_or_unknown_returns_not_found(): void
    {
        $this->get('/belajar-yuk/kelas-saya/iqro-anak/materi')->assertNotFound();
        $this->get('/belajar-yuk/kelas-saya/tidak-ada/materi')->assertNotFound();
        $this->get($this->fileUrl('iqro-anak', 1))->assertNotFound();
    }

    public function test_file_requires_valid_unexpired_signature(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materi/matematika-smp/1.pdf', '%PDF-contoh');

        $this->get('/belajar-yuk/kelas-saya/matematika-smp/materi/1/berkas')->assertForbidden();
        $this->get($this->fileUrl('matematika-smp', 1).'x')->assertForbidden();

        $url = $this->fileUrl('matematika-smp', 1);
        $this->travel(31)->minutes();
        $this->get($url)->assertForbidden();
    }

    public function test_downloadable_file_is_sent_from_private_disk_without_cache(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materi/matematika-smp/1.pdf', '%PDF-contoh');

        // Tanpa ?unduh=1 dokumen dibuka inline (untuk penampil); dengan ?unduh=1 diunduh.
        $this->assertStringStartsWith('inline', $this->get($this->fileUrl('matematika-smp', 1))->headers->get('Content-Disposition'));

        $response = $this->get($this->fileUrl('matematika-smp', 1, ['unduh' => 1]))->assertOk();
        $this->assertStringContainsString('attachment; filename=aljabar-bentuk-dan-operasi.pdf', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
    }

    public function test_view_only_file_is_served_inline(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materi/matematika-smp/2.mp4', 'video-contoh');

        $response = $this->get($this->fileUrl('matematika-smp', 2))->assertOk();
        $this->assertStringStartsWith('inline', $response->headers->get('Content-Disposition'));
    }

    public function test_signed_link_is_rejected_once_access_has_expired(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materi/tajwid-remaja/21.pdf', '%PDF-contoh');

        $this->get($this->fileUrl('tajwid-remaja', 21))->assertForbidden()->assertSee('Akses kelas sudah berakhir');
    }

    public function test_missing_file_or_material_returns_not_found(): void
    {
        Storage::fake('local');

        $this->get($this->fileUrl('matematika-smp', 1))->assertNotFound();
        $this->get($this->fileUrl('matematika-smp', 999))->assertNotFound();
    }

    public function test_my_courses_links_to_material_page(): void
    {
        $this->seed(\Database\Seeders\DemoParticipantSeeder::class);

        $this->actingAs(\App\Models\User::where('email', \App\Support\MockParticipant::participant()['email'])->sole())
            ->get('/belajar-yuk/kelas-saya')
            ->assertSee(route('participant.materials', 'matematika-smp'), false)
            ->assertDontSee(route('participant.materials', 'tajwid-remaja'), false);
    }

    public function test_material_routes_are_available_in_production_behind_login(): void
    {
        $this->app['env'] = 'production';
        Route::setRoutes(new RouteCollection);
        require base_path('routes/web.php');
        Route::getRoutes()->refreshNameLookups();

        foreach (['participant.materials', 'participant.materials.show', 'participant.materials.file'] as $name) {
            $this->assertContains('auth', Route::getRoutes()->getByName($name)->gatherMiddleware(), $name);
            $this->assertContains('student', Route::getRoutes()->getByName($name)->gatherMiddleware(), $name);
        }
        $this->assertContains('signed', Route::getRoutes()->getByName('participant.materials.file')->gatherMiddleware());
    }

    public function test_guest_is_sent_to_login_even_with_a_valid_signed_link(): void
    {
        $url = $this->fileUrl('matematika-smp', 1);
        auth()->logout();

        $this->get('/belajar-yuk/kelas-saya/matematika-smp/materi')->assertRedirect(route('participant.login'));
        $this->get($url)->assertRedirect(route('participant.login'));
    }

    public function test_another_student_cannot_open_materials_of_a_class_they_did_not_join(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materi/matematika-smp/1.pdf', '%PDF-contoh');
        $url = $this->fileUrl('matematika-smp', 1);

        $this->actingAs(\App\Models\User::factory()->create());
        $this->get('/belajar-yuk/kelas-saya/matematika-smp/materi')->assertNotFound();
        $this->get($url)->assertNotFound();
    }

    public function test_admin_account_is_refused(): void
    {
        $this->actingAs(\App\Models\User::factory()->admin()->create())
            ->get('/belajar-yuk/kelas-saya/matematika-smp/materi')->assertForbidden();
    }

    public function test_json_list_hides_private_paths(): void
    {
        $response = $this->getJson('/belajar-yuk/kelas-saya/matematika-smp/materi')
            ->assertOk()
            ->assertJsonPath('course.slug', 'matematika-smp')
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('data.0.title', 'Aljabar: bentuk dan operasi')
            ->assertJsonPath('data.0.is_downloadable', true);

        $this->assertStringNotContainsString('file_path', $response->getContent());
        $this->assertStringNotContainsString('materi\/matematika-smp\/1.pdf', $response->getContent());

        $this->getJson('/belajar-yuk/kelas-saya/tajwid-remaja/materi')
            ->assertForbidden()
            ->assertJsonPath('message', 'Akses kelas sudah berakhir.');
    }
}