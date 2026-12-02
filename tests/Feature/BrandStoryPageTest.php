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

    public function test_cursor_spotlight_and_tilt_are_present_only_on_brand_story(): void
    {
        $this->seed(ServiceProjectSeeder::class);

        $this->get('/cerita-brand')
            ->assertOk()
            ->assertSee('data-spotlight class="brand-spotlight pointer-events-none fixed inset-0 z-30" aria-hidden="true"', false)
            ->assertSeeInOrder(['class="spot-amber"', 'class="spot-red"'], false)
            ->assertDontSee('spot-dots', false)
            ->assertSee('data-tilt="12"', false);

        $this->get('/')->assertOk()->assertDontSee('data-spotlight', false);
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
