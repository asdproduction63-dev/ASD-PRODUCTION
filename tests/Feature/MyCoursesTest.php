<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class MyCoursesTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-03 10:00:00');

        $this->student = User::factory()->create(['name' => 'Raka Pratama']);
        $mtk = Course::factory()->create(['slug' => 'matematika-smp', 'title' => 'Matematika SMP', 'category' => 'akademik', 'level' => 'SMP', 'schedule_note' => 'Selasa & Jumat, 18.30 WIB']);
        $tajwid = Course::factory()->create(['slug' => 'tajwid-remaja', 'title' => 'Tajwid untuk Remaja', 'category' => 'agama_quran']);
        $lapsed = Course::factory()->create(['slug' => 'ipa-smp', 'title' => 'IPA Terpadu SMP']);
        CourseMaterial::factory()->count(3)->for($mtk)->create();

        Enrollment::factory()->for($this->student)->for($tajwid)->expired()->create(['enrolled_at' => '2026-07-01', 'expired_at' => '2026-10-31']);
        Enrollment::factory()->for($this->student)->for($mtk)->create(['enrolled_at' => '2026-11-03', 'expired_at' => '2027-01-31']);
        // Status masih "active" tetapi masa aksesnya sudah lewat → dianggap berakhir
        Enrollment::factory()->for($this->student)->for($lapsed)->create(['status' => 'active', 'enrolled_at' => '2026-08-01', 'expired_at' => '2026-11-30']);

        // Kelas milik peserta lain tidak boleh ikut tampil
        Enrollment::factory()->for(Course::factory()->create(['title' => 'Kelas Orang Lain']))->create();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/belajar-yuk/kelas-saya')->assertRedirect(route('participant.login'));
        $this->getJson('/belajar-yuk/kelas-saya')->assertUnauthorized();
    }

    public function test_admin_account_is_refused(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/belajar-yuk/kelas-saya')->assertForbidden();
    }

    public function test_page_lists_only_own_classes_active_first(): void
    {
        $html = $this->actingAs($this->student)->get('/belajar-yuk/kelas-saya')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertDontSee('Pratinjau area peserta')
            ->assertSee('Raka Pratama')
            ->assertSee('1 kelas aktif · 3 total')
            ->assertSee('3 materi')
            ->assertSee('31 Januari 2027')
            ->assertDontSee('Kelas Orang Lain')
            ->getContent();

        $this->assertLessThan(strpos($html, 'Tajwid untuk Remaja'), strpos($html, 'Matematika SMP'));
        $this->assertSame(1, substr_count($html, '>Aktif<'));
        $this->assertSame(2, substr_count($html, 'Akses berakhir'));
        $this->assertStringContainsString('https://wa.me/6287716873163?text=', $html);
        $this->assertStringContainsString('31 Oktober 2026', $html);
    }

    public function test_json_endpoint_returns_own_classes(): void
    {
        $response = $this->actingAs($this->student)->getJson('/belajar-yuk/kelas-saya')
            ->assertOk()
            ->assertJsonPath('meta', ['active_count' => 1, 'total' => 3])
            ->assertJsonPath('data.0.slug', 'matematika-smp')
            ->assertJsonPath('data.0.status', 'active')
            ->assertJsonPath('data.0.material_count', 3);

        $this->assertSame(['expired', 'expired'], [$response->json('data.1.status'), $response->json('data.2.status')]);
        $this->assertNull($response->json('data.1.materials_url'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringNotContainsString('Kelas Orang Lain', $response->getContent());
        $this->assertStringNotContainsString('file_path', $response->getContent());
    }

    public function test_empty_state_for_student_without_classes(): void
    {
        $this->actingAs(User::factory()->create())->get('/belajar-yuk/kelas-saya')
            ->assertOk()
            ->assertSee('Belum ada kelas')
            ->assertSee('0 kelas aktif · 0 total');
    }

    public function test_route_exists_in_production_behind_login(): void
    {
        $this->app['env'] = 'production';
        Route::setRoutes(new RouteCollection);
        require base_path('routes/web.php');
        Route::getRoutes()->refreshNameLookups();

        $this->assertTrue(Route::has('participant.courses'));
        $this->assertContains('auth', Route::getRoutes()->getByName('participant.courses')->gatherMiddleware());
        $this->assertTrue(Route::has('participant.materials'));
    }
}
