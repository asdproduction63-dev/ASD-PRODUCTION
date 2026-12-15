<?php

namespace Tests\Feature;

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

    public function test_topbar_lists_all_menu_items_with_icons_and_contact_button(): void
    {
        $topbar = $this->topbar('/');

        $this->assertStringContainsString('glass-bar sticky top-0', $topbar);
        $this->assertStringContainsString('aria-label="Navigasi utama"', $topbar);
        foreach (['Beranda', 'Layanan', 'Karya', 'Belajar Yuk!!', 'Cerita Brand', 'Kontak', 'Hubungi Saya'] as $label) {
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
            'beranda' => ['/', 'Beranda'],
            'layanan' => ['/layanan', 'Layanan'],
            'detail layanan' => ['/layanan/desain-grafis', 'Layanan'],
            'belajar yuk' => ['/layanan/belajar-yuk', 'Belajar Yuk!!'],
            'beranda belajar yuk' => ['/belajar-yuk', 'Belajar Yuk!!'],
            'karya' => ['/karya', 'Karya'],
            'detail karya' => ['/karya/wisuda-angkatan-2025', 'Karya'],
            'cerita brand' => ['/cerita-brand', 'Cerita Brand'],
        ];
    }

    #[DataProvider('activePages')]
    public function test_current_page_is_marked_active(string $url, string $label): void
    {
        $topbar = $this->topbar($url);

        $this->assertSame(1, substr_count($topbar, 'aria-current="page"'), "Tepat satu menu aktif di {$url}");
        $this->assertMatchesRegularExpression('#aria-current="page"[\s\S]*?</svg>\s*</span>\s*<span>'.preg_quote($label, '#').'</span>#', $topbar);
    }

    public function test_mobile_menu_panel_controls_are_present(): void
    {
        $topbar = $this->topbar('/karya');

        $this->assertStringContainsString('aria-controls="menu-utama"', $topbar);
        $this->assertStringContainsString('id="menu-utama"', $topbar);
        $this->assertStringContainsString("x-text=\"open ? 'Tutup menu' : 'Buka menu'\"", $topbar);
        $this->assertStringContainsString('@keydown.escape.window="open = false"', $topbar);
        // Panel tertutup tidak bisa difokus di HP, selalu aktif di desktop
        $this->assertStringContainsString('x-effect="$el.inert = !desktop && !open"', $topbar);
    }
}
