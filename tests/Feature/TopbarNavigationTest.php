<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TopbarNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    /** Ambil isi <header id="topbar"> dari halaman. */
    public static function topbarOf(string $html): string
    {
        return strstr(substr($html, strpos($html, '<header id="topbar"')), '</header>', true);
    }

    private function topbar(string $url): string
    {
        return self::topbarOf($this->get($url)->assertOk()->getContent());
    }

    public function test_topbar_lists_all_menu_items_and_contact_button(): void
    {
        $topbar = $this->topbar('/');

        $this->assertStringContainsString('class="sticky -top-11 z-50', $topbar);
        $this->assertStringContainsString('@scroll.window.passive="scrolled = window.scrollY > 44"', $topbar);
        $this->assertStringContainsString('topbar-glass', $topbar);
        $this->assertStringContainsString('aria-label="Navigasi utama"', $topbar);
        foreach (['Tentang', 'Layanan', 'Karya', 'Belajar Yuk!!', 'Kontak', 'Mulai Proyek'] as $label) {
            $this->assertStringContainsString($label, $topbar);
        }
        foreach ([route('services.index'), route('portfolio.index'), route('brand.story'), route('contact')] as $href) {
            $this->assertStringContainsString('href="'.$href.'"', $topbar);
        }
        // Tidak ada lagi sidebar maupun ruang kosong untuknya
        $html = $this->get('/')->getContent();
        $this->assertStringNotContainsString('id="sidebar"', $html);
        $this->assertStringNotContainsString('lg:pl-72', $html);
        $this->assertStringNotContainsString('sidebar-collapsed', $html);
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function activePages(): array
    {
        return [
            'layanan' => ['/layanan', 'Layanan'],
            'detail layanan' => ['/layanan/desain-grafis', 'Layanan'],
            'belajar yuk' => ['/layanan/belajar-yuk', 'Belajar Yuk!!'],
            'beranda belajar yuk' => ['/belajar-yuk', 'Belajar Yuk!!'],
            'karya' => ['/karya', 'Karya'],
            'detail karya' => ['/karya/wisuda-angkatan-2025', 'Karya'],
            'cerita brand' => ['/cerita-brand', 'Tentang'],
            'produk' => ['/produk', 'Produk'],
            'blog' => ['/blog', 'Blog'],
            'artikel' => ['/blog/yang-perlu-disiapkan-sebelum-membuat-website', 'Blog'],
        ];
    }

    #[DataProvider('activePages')]
    public function test_current_page_is_marked_active(string $url, string $label): void
    {
        $topbar = $this->topbar($url);

        $this->assertSame(1, substr_count($topbar, 'aria-current="page"'), "Tepat satu menu aktif di {$url}");
        $this->assertMatchesRegularExpression('#aria-current="page"[^>]*>\s*<span[^>]*>'.preg_quote($label, '#').'</span>#', $topbar);
    }

    public function test_home_is_marked_on_the_logo_link(): void
    {
        $topbar = $this->topbar('/');

        $this->assertSame(1, substr_count($topbar, 'aria-current="page"'));
        $this->assertMatchesRegularExpression('#href="'.preg_quote(route('home'), '#').'"\s+aria-current="page"#', $topbar);
    }

    public function test_menu_only_links_to_pages_that_exist(): void
    {
        preg_match_all('#href="('.preg_quote(url('/'), '#').'[^"\#]*)#', $this->topbar('/'), $m);

        foreach (array_unique($m[1]) as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_closing_section_is_on_every_page_except_contact(): void
    {
        foreach (['/', '/layanan', '/karya', '/cerita-brand', '/belajar-yuk'] as $url) {
            $this->get($url)->assertSee('Ceritakan apa yang sedang Anda siapkan.');
        }
        $this->get('/kontak')->assertDontSee('Ceritakan apa yang sedang Anda siapkan.');
    }

    public function test_footer_lists_only_active_services(): void
    {
        Service::where('slug', 'fotografi')->update(['is_active' => false]);

        $html = $this->get('/kontak')->getContent();
        $footer = substr($html, strpos($html, '<footer'));
        $this->assertStringContainsString('href="'.route('services.show', 'desain-grafis').'"', $footer);
        $this->assertStringNotContainsString('href="'.route('services.show', 'fotografi').'"', $footer);
    }

    public function test_mobile_menu_panel_controls_are_present(): void
    {
        $topbar = $this->topbar('/karya');

        $this->assertStringContainsString('aria-controls="menu-utama"', $topbar);
        $this->assertStringContainsString('id="menu-utama"', $topbar);
        $this->assertStringContainsString("x-text=\"open ? 'Tutup' : 'Menu'\"", $topbar);
        $this->assertStringContainsString('@keydown.escape.window="open = false"', $topbar);
        // Panel tertutup tidak bisa difokus di HP, selalu aktif di desktop
        $this->assertStringContainsString('x-effect="$el.inert = !desktop && !open"', $topbar);
    }
}
