<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Support\WorkHighlights;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandStoryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_shows_owner_values_and_logo_meaning(): void
    {
        $this->seed(ServiceProjectSeeder::class);

        $this->get('/cerita-brand')
            ->assertOk()
            ->assertSee('<title>Cerita Brand | ASD Production</title>', false)
            ->assertSeeInOrder(['id="sosok"', 'id="nilai"', 'id="logo"', 'id="cara"', 'id="karya"'], false)
            ->assertSee('Alif Septiandy David')
            // Teks dari pemilik brand (Desember 2026)
            ->assertSee('ASD Production dibangun oleh dua orang sahabat yang selalu bersama dalam keadaan apa pun.')
            ->assertSee('seperti lingkaran pada logo yang tidak terputus')
            // Tiga nilai dan makna logo
            ->assertSeeInOrder(['Berani', 'keberanian, semangat, dan kekuatan', 'Kreatif', 'kreativitas, optimisme, dan inovasi', 'Tuntas'])
            ->assertSeeInOrder(['A, S, D', 'Lingkaran', 'Kesatuan dan kesinambungan', 'Huruf yang simetris', 'stabilitas dan keandalan'])
            // Gambar pembuka adalah gambar contoh
            ->assertSee(WorkHighlights::AI_SAMPLE)
            // Cerita karangan AI sudah dihapus; hanya teks dari pemilik brand yang tampil
            ->assertDontSee('poster kegiatan masjid')
            ->assertDontSee('onsultasi awal gratis')
            ->assertDontSee('—')
            ->assertSee('alt="Logo ASD Production"', false);
    }

    public function test_official_logo_and_favicons_are_used_site_wide(): void
    {
        foreach (['images/brand/logo.png', 'images/brand/logo@2x.png', 'images/brand/logo-full.png', 'images/brand/og-image.jpg', 'images/brand/logo.webp', 'images/brand/logo@2x.webp', 'images/brand/logo-full.webp',
            'favicon.ico', 'favicon-32.png', 'apple-touch-icon.png', 'icon-192.png', 'icon-512.png'] as $file) {
            $this->assertFileExists(public_path($file));
        }
        [$w, $h] = getimagesize(public_path('images/brand/logo@2x.png'));
        $this->assertSame([1024, 1024], [$w, $h]);

        $this->get('/')
            ->assertOk()
            ->assertSee(asset('images/brand/logo.webp'), false)
            ->assertSee(asset('favicon.ico'), false)
            ->assertSee(asset('apple-touch-icon.png'), false)
            ->assertSee('<meta property="og:image" content="'.asset('images/brand/og-image.jpg').'">', false)
            ->assertSee('fetchpriority="high"', false)
            ->assertDontSee('favicon.svg', false)
            ->assertDontSee('<text x="32"', false); // logo SVG sementara sudah tidak dipakai
    }

    public function test_links_to_active_services_portfolio_and_whatsapp(): void
    {
        $this->seed(ServiceProjectSeeder::class);
        Service::where('slug', 'fotografi')->update(['is_active' => false]);

        $this->get('/cerita-brand')
            ->assertOk()
            ->assertSee('href="'.route('services.show', 'desain-grafis').'"', false)
            ->assertDontSee('href="'.route('services.show', 'fotografi').'"', false)
            ->assertSee('href="'.route('portfolio.index').'"', false)
            ->assertSee('https://wa.me/', false);
    }

    public function test_old_background_effects_are_gone(): void
    {
        foreach (['/cerita-brand', '/'] as $url) {
            $this->get($url)->assertOk()
                ->assertDontSee('data-vanta-net', false)
                ->assertDontSee('data-tilt', false)
                ->assertDontSee('text-gradient', false);
        }
    }

    public function test_old_theme_is_removed_from_assets(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));
        foreach (['--font-display', '--color-brand-red', '--color-ink', '.glass-panel', '.text-gradient', '.brand-net'] as $old) {
            $this->assertStringNotContainsString($old, $css);
        }
        $this->assertStringContainsString('prefers-reduced-motion: reduce', $css);

        // Pustaka latar bergerak dan huruf lama tidak lagi ikut dimuat pengunjung
        $this->assertStringNotContainsString('vanta', file_get_contents(base_path('package.json')));
        $this->assertStringNotContainsString("bunny('Bebas Neue'", file_get_contents(base_path('vite.config.js')));
    }

    public function test_motion_respects_reduced_motion_and_has_no_js_fallback(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();

        // Kelas js-motion hanya dipasang bila pengguna tidak memilih "kurangi animasi",
        // dan dicabut lagi bila skrip utama tidak berjalan.
        $this->assertStringContainsString("matchMedia('(prefers-reduced-motion: reduce)').matches) return;", $html);
        $this->assertStringContainsString("d.classList.add('js-motion')", $html);
        $this->assertStringContainsString("if (!d.classList.contains('motion-ready')) d.classList.remove('js-motion')", $html);
    }

    public function test_logo_section_explains_three_parts(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();
        $section = strstr(substr($html, strpos($html, 'id="logo"')), '</section>', true);

        $this->assertSame(3, substr_count($section, '<h3'));
        $this->assertStringContainsString('Inisial Alif Septiandy David', $section);
    }

    public function test_values_section_explains_the_logo_colors(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();
        $section = strstr(substr($html, strpos($html, 'id="nilai"')), '</section>', true);

        $this->assertSame(3, substr_count($section, '<h3'));
        $this->assertStringContainsString('Merah pada logo', $section);
        $this->assertStringContainsString('Kuning ke oranye pada huruf S', $section);
    }

    public function test_page_has_one_h1_and_three_work_steps(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();
        $section = strstr(substr($html, strpos($html, 'id="cara"')), '</section>', true);

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertSeeInOrderText(['1. Ceritakan kebutuhan', '2. Ngobrol dan tanya jawab', '3. Penawaran dan jadwal'], $section);
    }

    private function assertSeeInOrderText(array $needles, string $haystack): void
    {
        $offset = 0;
        foreach ($needles as $needle) {
            $pos = strpos($haystack, $needle, $offset);
            $this->assertNotFalse($pos, "Tidak ditemukan berurutan: {$needle}");
            $offset = $pos + strlen($needle);
        }
    }

    public function test_owner_section_shows_name_and_role(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();
        $section = strstr(substr($html, strpos($html, 'id="sosok"')), '</section>', true);

        $this->assertStringContainsString('Alif Septiandy David', $section);
        $this->assertStringContainsString('Desainer, pengembang web, fotografer &amp; pengajar', $section);
        // Tanpa foto: logo sebagai pengganti; tanpa biografi: tidak ada paragraf karangan
        $this->assertStringNotContainsString('alt="Foto Alif Septiandy David"', $section);
        $this->assertStringContainsString('dibangun oleh dua orang sahabat', $section);
    }

    public function test_owner_photo_is_used_when_file_exists(): void
    {
        $path = public_path('images/brand/alif.webp');
        $this->assertFileDoesNotExist($path, 'Foto asli sudah ada; test ini tidak boleh menimpanya.');
        file_put_contents($path, 'bukan-gambar-sungguhan');

        try {
            $this->get('/cerita-brand')
                ->assertOk()
                ->assertSee('src="'.asset('images/brand/alif.webp').'" alt="Foto Alif Septiandy David"', false);
        } finally {
            @unlink($path);
        }
    }

    public function test_page_links_to_contact_and_all_works(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();
        $main = strstr(substr($html, strpos($html, '<main')), '</main>', true);

        $this->assertStringContainsString('Mulai percakapan', $main);
        $this->assertStringContainsString('href="'.route('contact').'#kontak"', $main);
    }

    public function test_brand_story_is_reachable_from_home_and_footer(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('href="'.route('brand.story').'"', TopbarNavigationTest::topbarOf($html));
        $footer = substr($html, strpos($html, 'aria-label="Menu footer"'));
        $this->assertStringContainsString('href="'.route('brand.story').'"', $footer);

        // Di halaman Cerita Brand, menu footer ikut menandai halaman aktif
        $html = $this->get('/cerita-brand')->getContent();
        $footer = strstr(substr($html, strpos($html, 'aria-label="Menu footer"')), '</nav>', true);
        $this->assertMatchesRegularExpression('#href="'.preg_quote(route('brand.story'), '#').'"\s+aria-current="page"#', $footer);
    }

    public function test_portfolio_and_contact_calls_to_action(): void
    {
        $this->seed(ServiceProjectSeeder::class);
        $html = $this->get('/cerita-brand')->assertOk()->getContent();
        $cards = strstr(substr($html, strpos($html, 'id="karya"')), '</section>', true);

        // 2 karya pilihan, masing-masing dari layanan berbeda, menaut ke halaman detail
        preg_match_all('#href="'.preg_quote(url('/karya'), '#').'/([a-z0-9-]+)"#', $cards, $m);
        $slugs = array_values(array_unique($m[1]));
        $this->assertCount(2, $slugs);
        $services = \App\Models\Project::whereIn('slug', $slugs)->pluck('service_id')->unique();
        $this->assertCount(2, $services);
        $this->assertStringNotContainsString('toko-online-rotan', $cards); // draft

        // Tiga cara menghubungi
        $this->assertStringContainsString('https://wa.me/6287716873163', $html);
        $this->assertStringContainsString('href="'.route('contact').'#kontak"', $html);
        $this->assertStringContainsString('mailto:asdproduction63@gmail.com', $html);
    }

    public function test_portfolio_strip_hidden_when_no_featured_projects(): void
    {
        $this->seed(ServiceProjectSeeder::class);
        \App\Models\Project::query()->update(['is_featured' => false]);

        $this->get('/cerita-brand')->assertOk()->assertDontSee('id="karya"', false);
    }

    public function test_page_works_without_services(): void
    {
        $this->get('/cerita-brand')->assertOk()->assertDontSee('aria-label="Layanan ASD Production"', false);
    }

    public function test_header_menu_links_to_brand_story(): void
    {
        $this->get('/cerita-brand')->assertOk(); // layout butuh route
        $this->seed(ServiceProjectSeeder::class);

        $this->get('/')->assertOk()->assertSee('href="'.route('brand.story').'"', false);
    }
}
