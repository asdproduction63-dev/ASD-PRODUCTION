<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Support\BelajarYukLinks;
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

    public function test_home_shows_both_paths_categories_featured_process_and_faq(): void
    {
        $html = $this->get('/belajar-yuk')
            ->assertOk()
            ->assertSee('<title>Belajar Yuk!! | Kelas Mengaji &amp; Akademik | ASD Production</title>', false)
            ->assertSeeInOrder(['Kelas Online', 'Lihat 8 kelas', 'Guru ke Rumah', 'Ajukan kelas private'])
            ->assertSee('Pilih <span class="text-gradient">kategori</span>', false)
            ->assertSee('Cara <span class="text-gradient">mulai</span>', false)
            ->assertSee('Wilayah mana saja yang bisa didatangi guru?') // FAQ dari konten layanan di database
            ->getContent();

        $this->assertSame(2, substr_count($html, '4 kelas</span>'));
        // Kelas unggulan mewakili kedua kategori
        $featured = strstr(substr($html, strpos($html, 'Kelas <span class="text-gradient">unggulan</span>')), '</section>', true);
        $this->assertSame(3, substr_count($featured, '" target="_blank" rel="noopener" class="group flex flex-col rounded-3xl border'));
        $this->assertStringContainsString('Agama &amp; Al-Qur&#039;an', $featured);
        $this->assertStringContainsString('Akademik', $featured);
    }

    public function test_class_links_go_to_the_live_belajar_yuk_sites(): void
    {
        $html = $this->get('/belajar-yuk')->assertOk()->getContent();
        $main = strstr(substr($html, strpos($html, '<h1')), 'Cara <span class="text-gradient">mulai</span>', true);

        // Tidak ada lagi tautan ke halaman kelas/peserta di website ini.
        foreach (['courses.index', 'courses.private', 'participant.login'] as $route) {
            $this->assertStringNotContainsString('href="'.route($route), $main);
        }
        $this->assertDoesNotMatchRegularExpression('#href="'.preg_quote(url('/belajar-yuk/kelas'), '#').'#', $main);

        // Akademik: masuk, kelas online, kategori akademik, semua kelas. Ngaji: kelas private, kategori agama.
        $akademik = 'href="'.BelajarYukLinks::AKADEMIK.'" target="_blank" rel="noopener"';
        $ngaji = 'href="'.BelajarYukLinks::NGAJI.'" target="_blank" rel="noopener"';
        $this->assertGreaterThanOrEqual(4, substr_count($main, $akademik));
        $this->assertGreaterThanOrEqual(2, substr_count($main, $ngaji));
        $this->assertSame(
            substr_count($main, '<a href='),
            substr_count($main, $akademik) + substr_count($main, $ngaji),
        );
    }

    public function test_page_still_works_when_service_is_inactive(): void
    {
        Service::where('slug', 'belajar-yuk')->update(['is_active' => false]);

        $this->get('/belajar-yuk')
            ->assertOk()
            ->assertSee('Cara <span class="text-gradient">mulai</span>', false)   // alur bawaan
            ->assertDontSee('Sering <span class="text-gradient">ditanyakan</span>', false);
    }

    public function test_topbar_and_breadcrumbs_point_to_belajar_yuk_home(): void
    {
        $html = $this->get('/belajar-yuk')->getContent();
        $topbar = TopbarNavigationTest::topbarOf($html);
        $this->assertStringContainsString('href="'.route('belajar-yuk').'"', $topbar);
        $this->assertMatchesRegularExpression('#aria-current="page"[\s\S]*?Belajar Yuk!!</span>#', $topbar);

        foreach (['/belajar-yuk/kelas', '/belajar-yuk/kelas/iqro-anak', '/belajar-yuk/kelas-private'] as $url) {
            $this->get($url)->assertOk()->assertSee('href="'.route('belajar-yuk').'"', false);
        }
    }
}
