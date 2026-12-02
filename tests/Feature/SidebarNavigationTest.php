<?php

namespace Tests\Feature;

use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SidebarNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    /** Ambil isi <aside id="sidebar"> dari halaman. */
    private function sidebar(string $url): string
    {
        $html = $this->get($url)->assertOk()->getContent();

        return strstr(substr($html, strpos($html, '<aside id="sidebar"')), '</aside>', true);
    }

    public function test_sidebar_lists_all_menu_items_with_icons(): void
    {
        $sidebar = $this->sidebar('/');

        $this->assertStringContainsString('aria-label="Navigasi utama"', $sidebar);
        $this->assertStringContainsString('glass-panel', $sidebar);
        foreach (['Beranda', 'Layanan', 'Karya', 'Belajar Yuk!!', 'Cerita Brand', 'Kontak', 'Hubungi Saya'] as $label) {
            $this->assertStringContainsString($label, $sidebar);
        }
        // Satu ikon per menu + ikon WhatsApp pada tombol kontak
        $this->assertGreaterThanOrEqual(7, substr_count($sidebar, '<svg'));
        foreach ([route('services.index'), route('portfolio.index'), route('brand.story'), route('home').'#kontak'] as $href) {
            $this->assertStringContainsString('href="'.$href.'"', $sidebar);
        }
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function activePages(): array
    {
        return [
            'beranda' => ['/', 'Beranda'],
            'layanan' => ['/layanan', 'Layanan'],
            'detail layanan' => ['/layanan/desain-grafis', 'Layanan'],
            'belajar yuk' => ['/layanan/belajar-yuk', 'Belajar Yuk!!'],
            'karya' => ['/karya', 'Karya'],
            'detail karya' => ['/karya/wisuda-angkatan-2025', 'Karya'],
            'cerita brand' => ['/cerita-brand', 'Cerita Brand'],
        ];
    }

    #[DataProvider('activePages')]
    public function test_current_page_is_marked_active(string $url, string $label): void
    {
        $sidebar = $this->sidebar($url);

        $this->assertSame(1, substr_count($sidebar, 'aria-current="page"'), "Tepat satu menu aktif di {$url}");
        $this->assertMatchesRegularExpression('#aria-current="page"[\s\S]*?</svg>\s*</span>\s*<span[^>]*>'.preg_quote($label, '#').'</span>#', $sidebar);
    }

    public function test_mobile_drawer_controls_are_present(): void
    {
        $html = $this->get('/karya')->assertOk()->getContent();

        $this->assertStringContainsString('aria-controls="sidebar"', $html);
        $this->assertStringContainsString('Buka menu', $html);
        $this->assertStringContainsString('Tutup menu', $html);
        $this->assertStringContainsString('@keydown.escape.window="open = false"', $html);
        $this->assertStringContainsString('x-effect="$el.inert = !desktop && !open"', $html);
        // Konten bergeser di desktop agar tidak tertutup sidebar (lebar & saat diciut)
        $this->assertMatchesRegularExpression('#<main class="[^"]*lg:pl-72 lg:collapsed:pl-28"#', $html);
    }

    public function test_sidebar_can_be_collapsed_on_desktop_and_remembers_choice(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        // Tombol ciutkan/lebarkan
        $this->assertStringContainsString('@click="toggleCollapse()"', $html);
        $this->assertStringContainsString(':title="collapsed ? \'Lebarkan sidebar\' : \'Ciutkan sidebar\'"', $html);
        // Pilihan disimpan dan dipulihkan sebelum render (tanpa kedipan)
        $this->assertStringContainsString("localStorage.setItem('asd-sidebar-collapsed'", $html);
        $this->assertStringContainsString("localStorage.getItem('asd-sidebar-collapsed') === '1') d.classList.add('sidebar-collapsed')", $html);
        // Saat diciut: lebar ikon saja, nama menu tetap terbaca screen reader + tooltip
        $this->assertStringContainsString('lg:collapsed:w-20', $html);
        $this->assertStringContainsString('lg:collapsed:sr-only">Beranda</span>', $html);
        $this->assertSame(6, substr_count($html, 'glass-tooltip pointer-events-none'));
    }
}
