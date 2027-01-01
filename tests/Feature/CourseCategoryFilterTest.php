<?php

namespace Tests\Feature;

use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCategoryFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\RedirectToBelajarYukSites::class); // halaman kelas lama tetap diuji
        $this->seed(ServiceProjectSeeder::class);
    }

    /** Judul kelas yang TAMPIL (artikel tanpa style display:none). */
    private function visibleTitles(string $html): array
    {
        preg_match_all('#<article(?![^>]*display: none)[^>]*data-kategori="[^"]+"[^>]*>[\s\S]*?<h3[^>]*>([\s\S]*?)</h3>#', $html, $m);

        return array_map(fn ($t) => html_entity_decode(trim(strip_tags($t)), ENT_QUOTES), $m[1]);
    }

    public function test_lists_all_classes_with_category_tabs_and_counts(): void
    {
        $html = $this->get('/belajar-yuk/kelas')
            ->assertOk()
            ->assertSee('<title>Kelas Online Belajar Yuk!! | ASD Production</title>', false)
            ->assertSee('aria-label="Saring kategori kelas"', false)
            ->assertSeeInOrder(['Semua', '8', "Agama &amp; Al-Qur&#039;an", '4', 'Akademik', '4'], false)
            ->getContent();

        $this->assertCount(8, $this->visibleTitles($html));
        $this->assertSame(8, substr_count($html, 'Tanya harga:'));
        $this->assertStringContainsString('Senin &amp; Rabu, 16.00 WIB', $html);
    }

    public function test_category_query_filters_without_javascript(): void
    {
        $html = $this->get('/belajar-yuk/kelas?kategori=akademik')->assertOk()->getContent();

        $titles = $this->visibleTitles($html);
        $this->assertCount(4, $titles);
        $this->assertContains('Matematika SMP', $titles);
        $this->assertNotContains('Tahsin Al-Qur\'an Dewasa', $titles);
        // Tab aktif ditandai untuk pembaca layar
        $this->assertMatchesRegularExpression('#href="[^"]*kategori=akademik"[^>]*aria-current="true"#', $html);
        // Semua kelas tetap dirender (tersembunyi) supaya penyaring di browser bisa beralih tanpa memuat ulang
        $this->assertSame(8, substr_count($html, 'data-kategori="'));
    }

    public function test_category_and_level_combine(): void
    {
        $titles = $this->visibleTitles($this->get('/belajar-yuk/kelas?kategori=agama-quran&jenjang=SD')->getContent());

        $this->assertSame(['Hafalan Juz 30'], $titles);
    }

    public function test_unknown_filter_values_are_ignored(): void
    {
        $this->assertCount(8, $this->visibleTitles($this->get('/belajar-yuk/kelas?kategori=sulap&jenjang=Kuliah')->getContent()));
    }

    public function test_empty_result_shows_empty_state(): void
    {
        $html = $this->get('/belajar-yuk/kelas?kategori=agama-quran&jenjang=SMA')->assertOk()->getContent();

        $this->assertSame([], $this->visibleTitles($html));
        $this->assertStringContainsString('Belum ada kelas untuk pilihan ini', $html);
        $this->assertDoesNotMatchRegularExpression('#<div x-show="count === 0" style="display: none"#', $html);
    }

    public function test_register_button_prefills_whatsapp_message(): void
    {
        $this->get('/belajar-yuk/kelas')
            ->assertOk()
            ->assertSee(rawurlencode('ingin mendaftar kelas "Matematika SMP"'), false);
    }

    public function test_belajar_yuk_page_links_to_class_list_and_topbar_marks_it_active(): void
    {
        $this->get('/layanan/belajar-yuk')->assertOk()->assertSee('href="'.route('belajar-yuk').'#kelas"', false);

        $html = $this->get('/belajar-yuk/kelas')->getContent();
        $topbar = TopbarNavigationTest::topbarOf($html);
        $this->assertMatchesRegularExpression('#aria-current="page"[\s\S]*?Belajar Yuk!!</span>#', $topbar);
    }
}
