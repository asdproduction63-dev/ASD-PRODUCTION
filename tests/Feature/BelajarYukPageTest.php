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

    public function test_home_shows_both_paths_class_list_process_and_faq(): void
    {
        $html = $this->get('/belajar-yuk')
            ->assertOk()
            ->assertSee('<title>Belajar Yuk!! | Kelas Mengaji &amp; Akademik | ASD Production</title>', false)
            ->assertSeeInOrder(['Kelas online', 'Lihat 8 kelas', 'Guru ke rumah', 'Ajukan kelas private'])
            ->assertSeeInOrder(['Pilih kelas', "Agama & Al-Qur'an", 'Mengaji Iqro untuk Anak', 'Akademik', 'Matematika SMP'])
            ->assertSee('Cara mulai belajar')
            ->assertSee('Wilayah mana saja yang bisa didatangi guru?') // FAQ dari konten layanan di database
            ->getContent();

        // Semua kelas dari data situs tampil; harganya ditanyakan ke admin
        $this->assertSame(count(MockCourses::all()), substr_count($html, '<article class="border-b'));
        foreach (MockCourses::all() as $course) {
            $this->assertStringContainsString(e(MockCourses::askLinks($course['title'])['whatsapp']), $html);
            $this->assertStringContainsString(e(MockCourses::askLinks($course['title'])['email']), $html);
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

        // Akademik: masuk, kelas online, kategori dan tiap kelasnya. Ngaji: kelas private, kategori agama.
        $akademik = 'href="'.BelajarYukLinks::AKADEMIK.'" target="_blank" rel="noopener"';
        $ngaji = 'href="'.BelajarYukLinks::NGAJI.'" target="_blank" rel="noopener"';
        $this->assertGreaterThanOrEqual(4, substr_count($main, $akademik));
        $this->assertGreaterThanOrEqual(2, substr_count($main, $ngaji));
        $this->assertSame(
            substr_count($main, '<a '),
            substr_count($main, $akademik) + substr_count($main, $ngaji) + substr_count($main, 'href="#kelas"')
                + 2 * count(MockCourses::all()), // tanya harga: WhatsApp dan email
        );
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

        foreach (['/belajar-yuk/kelas', '/belajar-yuk/kelas/iqro-anak', '/belajar-yuk/kelas-private'] as $url) {
            $this->get($url)->assertOk()->assertSee('href="'.route('belajar-yuk').'"', false);
        }
    }
}
