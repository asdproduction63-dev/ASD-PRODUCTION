<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Support\BelajarYukLinks;
use App\Support\MockCourses;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BelajarYukPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_home_shows_both_sites_process_and_faq(): void
    {
        $html = $this->get('/belajar-yuk')
            ->assertOk()
            ->assertSee('<title>Belajar Yuk!! | Kelas Mengaji &amp; Akademik | ASD Production</title>', false)
            ->assertSeeInOrder(['Pilih kelas', "Agama & Al-Qur'an", 'Lihat kelas', 'Lihat jadwal', 'Akademik', 'Lihat kelas', 'Lihat jadwal'])
            ->assertSee('Cara mulai belajar')
            ->assertSee('Wilayah mana saja yang bisa didatangi guru?') // FAQ dari konten layanan di database
            ->getContent();

        foreach (['agama', 'akademik'] as $site) {
            $this->assertFileExists(public_path("images/brand/belajaryuk-{$site}.png"));
            $this->assertStringContainsString("images/brand/belajaryuk-{$site}.png", $html);
        }

        $this->assertSame(8, substr_count($html, 'class="learn-float'));
        foreach (['agama-ikon', 'akademik-ikon', 'akademik-terang'] as $logo) {
            $this->assertFileExists(public_path("images/brand/belajaryuk-{$logo}.webp"));
        }

        // Jadwal dan kelas contoh tidak ditampilkan lagi; yang asli ada di kedua situs
        $this->assertDoesNotMatchRegularExpression('/\d{2}\.\d{2} WIB/', $html);
        foreach (MockCourses::all() as $course) {
            $this->assertStringNotContainsString(e($course['title']), $html);
        }
    }

    public function test_class_links_go_to_the_live_belajar_yuk_sites(): void
    {
        $html = $this->get('/belajar-yuk')->assertOk()->getContent();
        $main = strstr(substr($html, strpos($html, '<h1')), 'Cara mulai belajar', true);

        // Tidak ada lagi tautan ke halaman kelas/peserta di website ini.
        foreach (['courses.index', 'courses.private', 'participant.login'] as $route) {
            $this->assertStringNotContainsString('href="'.route($route), $main);
        }
        $this->assertDoesNotMatchRegularExpression('#href="'.preg_quote(url('/belajar-yuk/kelas'), '#').'#', $main);

        $this->assertSame('https://by-akademik.asdcorp.id/', BelajarYukLinks::AKADEMIK);
        $this->assertSame('https://by-agama.asdcorp.id/', BelajarYukLinks::NGAJI);
        $this->assertStringNotContainsString('vercel.app', $main);

        foreach ([BelajarYukLinks::AKADEMIK, BelajarYukLinks::NGAJI, BelajarYukLinks::JADWAL_AKADEMIK, BelajarYukLinks::JADWAL_NGAJI] as $url) {
            $this->assertStringContainsString('href="'.$url.'" target="_blank" rel="noopener"', $main);
        }
        $this->assertSame('https://by-agama.asdcorp.id/jadwal', BelajarYukLinks::JADWAL_NGAJI);
    }

    public function test_page_still_works_when_service_is_inactive(): void
    {
        Service::where('slug', 'belajar-yuk')->update(['is_active' => false]);

        $this->get('/belajar-yuk')
            ->assertOk()
            ->assertSee('Cara mulai belajar')   // alur bawaan
            ->assertDontSee('Sering ditanyakan');
    }

    public function test_topbar_and_breadcrumbs_point_to_belajar_yuk_home(): void
    {
        $html = $this->get('/belajar-yuk')->getContent();
        $topbar = TopbarNavigationTest::topbarOf($html);
        $this->assertStringContainsString('href="'.route('belajar-yuk').'"', $topbar);
        $this->assertMatchesRegularExpression('#aria-current="page"[\s\S]*?Belajar Yuk!!</span>#', $topbar);

    }

    public function test_old_class_pages_redirect_to_the_sites(): void
    {
        $this->get('/belajar-yuk/kelas')->assertRedirect(route('belajar-yuk').'#kelas');
        $this->get('/belajar-yuk/kelas?kategori=akademik')->assertRedirect(BelajarYukLinks::AKADEMIK);
        $this->get('/belajar-yuk/kelas/matematika-smp')->assertRedirect(BelajarYukLinks::AKADEMIK);
        $this->get('/belajar-yuk/kelas/iqro-anak')->assertRedirect(BelajarYukLinks::NGAJI);
        $this->get('/belajar-yuk/kelas-private')->assertRedirect(BelajarYukLinks::NGAJI);
        $this->get('/belajar-yuk/kelas/tidak-ada')->assertNotFound();
    }
}
