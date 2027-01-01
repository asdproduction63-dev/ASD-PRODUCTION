<?php

namespace Tests\Feature;

use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseDetailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\RedirectToBelajarYukSites::class); // halaman kelas lama tetap diuji
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_detail_shows_info_topics_and_registration(): void
    {
        $this->get('/belajar-yuk/kelas/matematika-smp')
            ->assertOk()
            ->assertSee('<title>Matematika SMP | Kelas Belajar Yuk!! | ASD Production</title>', false)
            ->assertSee('Pendampingan materi aljabar, geometri, dan persiapan ujian sekolah.')
            ->assertSeeInOrder(['Aljabar dan persamaan linear', 'Geometri dan bangun ruang', 'Statistika dasar', 'Pembahasan soal ujian'])
            ->assertSeeInOrder(['Biaya ditanyakan ke admin', 'Jenjang', 'SMP', 'Jadwal', 'Selasa &amp; Jumat, 18.30 WIB', 'Durasi sesi', '90 menit', 'Tanya harga lewat WhatsApp', 'Tanya harga lewat email'], false)
            ->assertSee(rawurlencode('ingin mendaftar kelas "Matematika SMP"'), false)
            ->assertSee('href="'.route('courses.index', ['kategori' => 'akademik']).'"', false);
    }

    public function test_related_classes_prefer_same_category_and_exclude_itself(): void
    {
        $html = $this->get('/belajar-yuk/kelas/matematika-smp')->assertOk()->getContent();
        $related = strstr(substr($html, strpos($html, 'Kelas lainnya')), '</section>', true);

        // url() membuang "/" di akhir, jadi tambahkan sendiri agar tautan "Semua kelas" tidak ikut terhitung
        $this->assertSame(3, substr_count($related, 'href="'.url('/belajar-yuk/kelas').'/'));
        $this->assertStringNotContainsString(route('courses.show', 'matematika-smp'), $related);
        // IPA SMP (akademik + SMP) paling relevan, lalu kelas akademik lain
        $this->assertLessThan(strpos($related, 'Bahasa Inggris Percakapan'), strpos($related, 'IPA Terpadu SMP'));
        $this->assertStringNotContainsString('Tahsin', $related);
    }

    public function test_class_list_links_to_detail_pages(): void
    {
        $this->get('/belajar-yuk/kelas')
            ->assertOk()
            ->assertSee('href="'.route('courses.show', 'tahsin-dewasa').'"', false);
    }

    public function test_unknown_class_returns_404(): void
    {
        $this->get('/belajar-yuk/kelas/tidak-ada')->assertNotFound();
        $this->get('/belajar-yuk/kelas/BUKAN_SLUG')->assertNotFound();
    }

    public function test_topbar_marks_belajar_yuk_active_on_detail(): void
    {
        $html = $this->get('/belajar-yuk/kelas/iqro-anak')->assertOk()->getContent();
        $topbar = TopbarNavigationTest::topbarOf($html);

        $this->assertMatchesRegularExpression('#aria-current="page"[\s\S]*?Belajar Yuk!!</span>#', $topbar);
    }
}
