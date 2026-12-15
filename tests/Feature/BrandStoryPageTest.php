<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandStoryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_shows_owner_logo_typography_and_color_philosophy(): void
    {
        $this->seed(ServiceProjectSeeder::class);

        $this->get('/cerita-brand')
            ->assertOk()
            ->assertSee('<title>Cerita Brand | ASD Production</title>', false)
            ->assertSeeInOrder(['id="sosok"', 'id="logo"', 'id="tipografi"', 'id="warna"'], false)
            ->assertSee('Alif Septiandy David')
            // Teks filosofi resmi (dokumen "LOGO DAN PILOSOPI")
            ->assertSee('kesatuan, kesempurnaan, dan kesinambungan')
            ->assertSee('stabilitas dan keandalan')
            ->assertSee('Karakter uppercase')
            ->assertSee('semangat, kekuatan, dan keberanian')
            ->assertSee('kreativitas, inovasi, dan optimisme')
            ->assertSee('Bebas Neue')
            // Warna diambil dari logo
            ->assertSee('#E70000')
            ->assertSee('#D4C800')
            ->assertSee('linear-gradient(to right, #9A0000, #E70000, #EC9000, #D4C800)', false)
            ->assertSee('Gradasi Merah–Kuning')
            // Teks dari pemilik brand (Desember 2026)
            ->assertSee('Ketiga huruf A, S, dan D disusun menjadi satu lingkaran utuh')
            ->assertSee('Gradasi kuning ke oranye pada huruf S di tengah')
            ->assertSee('Huruf yang tegas dan latar yang gelap membuat logo terlihat kuat, profesional, dan modern.')
            ->assertSee('Dibangun oleh dua sahabat')
            ->assertSee('ASD Production dibangun oleh dua orang sahabat yang selalu bersama dalam keadaan apa pun.')
            // Cerita karangan AI sudah dihapus; hanya teks dari pemilik brand yang tampil
            ->assertDontSee('poster kegiatan masjid')
            ->assertDontSee('onsultasi awal gratis')
            ->assertDontSee('—')
            ->assertSee('seperti lingkaran pada logo yang tidak terputus')
            ->assertSee('Secara keseluruhan, logo ini mencerminkan sosok yang kuat, berani, inovatif, dan berorientasi pada kesuksesan')
            ->assertSee('images/brand/logo-full.webp', false)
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

    public function test_vanta_net_background_and_tilt_are_present_only_on_brand_story(): void
    {
        $this->seed(ServiceProjectSeeder::class);

        $this->get('/cerita-brand')
            ->assertOk()
            ->assertSee('<div data-vanta-net class="brand-net pointer-events-none fixed inset-0 -z-10" aria-hidden="true"></div>', false)
            ->assertDontSee('data-spotlight', false)
            ->assertSee('data-tilt="12"', false);

        $this->get('/')->assertOk()->assertDontSee('data-vanta-net', false);
    }

    public function test_vanta_net_uses_logo_colours_and_respects_reduced_motion(): void
    {
        $js = file_get_contents(resource_path('js/vanta-net.js'));

        $this->assertStringContainsString('red: 0xe70000', $js);
        $this->assertStringContainsString("prefers-reduced-motion: reduce", $js);
        // Pustaka dimuat dinamis (tidak membebani bundel halaman lain)
        $this->assertStringContainsString("import('vanta/dist/vanta.net.min')", $js);
        $this->assertStringContainsString("import('three')", $js);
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

    public function test_logo_anatomy_highlights_each_philosophy_point(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();
        $section = strstr(substr($html, strpos($html, 'id="logo"')), '</section>', true);

        // Overlay SVG di atas logo resmi, dengan sorotan untuk tiap poin
        $this->assertStringContainsString('viewBox="0 0 1200 1054"', $section);
        $this->assertStringContainsString('id="logo-focus-circle"', $section);
        $this->assertStringContainsString('id="logo-focus-text"', $section);
        foreach ([1, 2, 3, 4] as $n) {
            $this->assertStringContainsString("active === {$n}", $section);
            $this->assertStringContainsString("@click=\"toggle({$n})\"", $section);
        }
        // Empat poin filosofi bisa dipilih (tombol dengan status untuk pembaca layar)
        $this->assertSame(4, substr_count($section, 'class="flex w-full gap-4 text-left'));
        $this->assertStringContainsString(':aria-pressed="active === 1 ? \'true\' : \'false\'"', $section);
        // Tur otomatis menghormati "kurangi animasi"
        $this->assertStringContainsString("matchMedia('(prefers-reduced-motion: reduce)').matches) return;", $section);
    }

    public function test_color_section_shows_where_each_color_lives_in_the_logo(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();
        $section = strstr(substr($html, strpos($html, 'id="warna"')), '</section>', true);

        $this->assertStringContainsString('Warna di dalam logo', $section);
        $this->assertStringContainsString('id="warna-only-s"', $section);
        foreach (['merah', 'kuning', 'hitam', 'gradasi'] as $key) {
            $this->assertStringContainsString("@click=\"pick('{$key}')\"", $section);
        }
        $this->assertStringContainsString('Merah mengisi huruf A, D, dan tulisan ASD PRODUCTION.', $section);
        $this->assertStringContainsString('Kuning ke oranye ada pada huruf S di tengah', $section);
        // Kartu warna & gradasi ikut menyorot logo saat diarahkan
        $this->assertSame(3, substr_count($section, '@mouseenter="pick(\'merah\')"') + substr_count($section, '@mouseenter="pick(\'kuning\')"') + substr_count($section, '@mouseenter="pick(\'hitam\')"') - 3);
        $this->assertStringContainsString("@mouseenter=\"pick('gradasi')\" :class", $section);
        // Kode warna tetap bisa disalin
        $this->assertStringContainsString('Salin kode warna #E70000', $section);
    }

    public function test_typography_section_has_type_tester_and_scale(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();
        $section = strstr(substr($html, strpos($html, 'id="tipografi"')), '</section>', true);

        // Coba huruf: input teks, pengatur ukuran, pilihan warna
        $this->assertStringContainsString('<label for="type-tester"', $section);
        $this->assertStringContainsString('id="type-tester" type="text" x-model="text"', $section);
        $this->assertStringContainsString('type="range" min="40" max="160"', $section);
        $this->assertStringContainsString('x-text="text.trim() || defaultText"', $section);
        // Skala tipografi yang dipakai di website
        $this->assertSeeInOrderText(['Judul halaman', 'Bebas Neue · 72px', 'Judul bagian', 'Judul kartu', 'Teks isi', 'Inter · 16px', 'Keterangan'], $section);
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

    public function test_owner_section_shows_name_initials_and_direct_contact(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();
        $section = strstr(substr($html, strpos($html, 'id="sosok"')), '</section>', true);

        $this->assertStringContainsString('Alif Septiandy David', $section);
        $this->assertStringContainsString('Inisial yang menjadi logo', $section);
        foreach (['Alif', 'Septiandy', 'David'] as $word) {
            $this->assertStringContainsString('text-neutral-200">'.$word.'</span>', $section);
        }
        $this->assertStringContainsString('Ngobrol langsung dengan Alif', $section);
        $this->assertStringContainsString(rawurlencode('saya baca cerita brand ASD Production'), $section);
        // Tanpa foto: logo sebagai pengganti; tanpa biografi: tidak ada paragraf karangan
        $this->assertStringNotContainsString('alt="Foto Alif Septiandy David"', $section);
        $this->assertStringContainsString('Dibangun oleh dua sahabat', $section);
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

    public function test_section_nav_links_every_section_and_spies_scroll(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();

        $this->assertStringContainsString('aria-label="Bagian halaman Cerita Brand"', $html);
        $this->assertStringContainsString('@scroll.window.throttle.100ms="spy()"', $html);
        foreach (['sosok', 'logo', 'tipografi', 'warna', 'makna'] as $id) {
            $this->assertStringContainsString('href="#'.$id.'"', $html);
            $this->assertMatchesRegularExpression('#<section id="'.$id.'" data-cerita-bagian#', $html);
        }
    }

    public function test_brand_story_is_reachable_from_home_and_footer(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('Kenali cerita di balik brand', $html);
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
        $cards = substr($html, strpos($html, 'Karya <span class="text-gradient">pilihan</span>'));
        $cards = strstr($cards, '</section>', true);

        // 3 karya pilihan, masing-masing dari layanan berbeda, menaut ke halaman detail
        preg_match_all('#href="'.preg_quote(url('/karya'), '#').'/([a-z0-9-]+)"#', $cards, $m);
        $slugs = array_values(array_unique($m[1]));
        $this->assertCount(3, $slugs);
        $services = \App\Models\Project::whereIn('slug', $slugs)->pluck('service_id')->unique();
        $this->assertCount(3, $services);
        $this->assertStringNotContainsString('toko-online-rotan', $cards); // draft

        // Tiga cara menghubungi
        $this->assertStringContainsString('<span class="whitespace-nowrap">· 0877-1687-3163</span>', $html); // nomor tidak terpotong
        $this->assertStringContainsString('href="'.route('contact').'#kontak"', $html);
        $this->assertStringContainsString('mailto:asdproduction63@gmail.com', $html);
    }

    public function test_portfolio_strip_hidden_when_no_featured_projects(): void
    {
        $this->seed(ServiceProjectSeeder::class);
        \App\Models\Project::query()->update(['is_featured' => false]);

        $this->get('/cerita-brand')->assertOk()->assertDontSee('Karya <span class="text-gradient">pilihan</span>', false);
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
