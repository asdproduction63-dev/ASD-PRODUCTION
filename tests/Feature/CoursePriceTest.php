<?php

namespace Tests\Feature;

use App\Support\MockCourses;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class CoursePriceTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    public function test_rupiah_format_uses_dot_thousands_without_decimals(): void
    {
        $this->assertSame('Rp150.000', MockCourses::rupiah(150000));
        $this->assertSame('Rp1.250.000', MockCourses::rupiah(1250000));
        $this->assertNull(MockCourses::rupiah(null));
    }

    public function test_price_component_shows_amount_per_month(): void
    {
        $html = Blade::render('<x-course-price :price="150000" caption />');

        $this->assertStringContainsString('Biaya per bulan', $html);
        $this->assertStringContainsString('Rp150.000</span>', $html);
        $this->assertStringContainsString('/ bulan', $html);
    }

    public function test_free_and_unknown_prices_are_never_shown_as_rp0(): void
    {
        $free = Blade::render('<x-course-price :price="0" />');
        $this->assertStringContainsString('Gratis', $free);
        $this->assertStringNotContainsString('Rp0', $free);

        $unknown = Blade::render('<x-course-price :price="null" />');
        $this->assertStringContainsString('Biaya ditanyakan ke admin', $unknown);
        $this->assertStringNotContainsString('Rp', $unknown);
        $this->assertStringNotContainsString('/ bulan', $unknown);
    }

    public function test_public_pages_show_no_price_and_ask_admin_instead(): void
    {
        $this->seed(\Database\Seeders\ServiceProjectSeeder::class);
        $this->withoutMiddleware(\App\Http\Middleware\RedirectToBelajarYukSites::class);

        foreach (['/belajar-yuk', '/belajar-yuk/kelas', '/belajar-yuk/kelas/matematika-smp'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('#Rp\s?\d#', $html, $url);
            $this->assertStringNotContainsString('/ bulan', $html, $url);
            $this->assertStringContainsString('https://wa.me/6287716873163?text='.rawurlencode('Halo Kak Alif, saya ingin menanyakan harga kelas'), $html, $url);
            $this->assertStringContainsString('mailto:asdproduction63@gmail.com?subject='.rawurlencode('Tanya harga kelas'), $html, $url);
        }
    }
}
