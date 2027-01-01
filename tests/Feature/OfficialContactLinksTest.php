<?php

namespace Tests\Feature;

use App\Support\MockData;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Setiap tautan WhatsApp & email di situs harus menuju kontak resmi ASD Production.
 */
class OfficialContactLinksTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = [
        '/', '/kontak?layanan=fotografi', '/layanan', '/layanan/belajar-yuk', '/layanan/desain-grafis',
        '/karya', '/karya/identitas-kedai-kopi-nusantara', '/cerita-brand',
        '/belajar-yuk/kelas', '/belajar-yuk/kelas/tahsin-dewasa', '/belajar-yuk/kelas-private', '/kontak', '/belajar-yuk',
        '/produk', '/blog', '/blog/yang-perlu-disiapkan-sebelum-membuat-website',
    ];

    private const API = ['/api/beranda', '/api/layanan/belajar-yuk', '/api/karya/wisuda-angkatan-2025'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\RedirectToBelajarYukSites::class); // halaman kelas lama tetap diuji
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_every_whatsapp_and_email_link_uses_the_official_contact(): void
    {
        foreach (self::PAGES as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            preg_match_all('#https://wa\.me/(\d+)#', $html, $wa);
            preg_match_all('#mailto:([^?"\']+)#', $html, $mail);

            $this->assertNotEmpty($wa[1], "Tidak ada tautan WhatsApp di {$url}");
            $this->assertNotEmpty($mail[1], "Tidak ada tautan email di {$url}");
            $this->assertSame([MockData::WHATSAPP], array_values(array_unique($wa[1])), "Nomor WhatsApp asing di {$url}");
            $this->assertSame([MockData::EMAIL], array_values(array_unique($mail[1])), "Email asing di {$url}");
        }
    }

    public function test_api_contact_links_use_the_official_contact(): void
    {
        foreach (self::API as $url) {
            $body = $this->getJson($url)->assertOk()->getContent();

            preg_match_all('#wa\.me\\\\?/(\d+)#', $body, $wa);
            $this->assertNotEmpty($wa[1], "Tidak ada tautan WhatsApp di {$url}");
            $this->assertSame([MockData::WHATSAPP], array_values(array_unique($wa[1])), "Nomor WhatsApp asing di {$url}");
        }
    }

    public function test_whatsapp_number_is_shown_in_readable_form(): void
    {
        $this->assertSame('0877-1687-3163', MockData::phoneDisplay(MockData::WHATSAPP));

        $this->get('/')
            ->assertOk()
            ->assertSee('0877-1687-3163')
            ->assertSee(MockData::EMAIL);
    }

    public function test_structured_contact_data_for_search_engines(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $data = json_decode($m[1], true);

        $this->assertSame('Organization', $data['@type']);
        $this->assertSame('+'.MockData::WHATSAPP, $data['contactPoint'][0]['telephone']);
        $this->assertSame(MockData::EMAIL, $data['email']);
    }

    public function test_external_whatsapp_links_open_safely_in_new_tab(): void
    {
        $html = $this->get('/cerita-brand')->assertOk()->getContent();

        preg_match_all('#<a[^>]+href="https://wa\.me/[^"]*"[^>]*>#', $html, $links);
        $this->assertNotEmpty($links[0]);
        foreach ($links[0] as $tag) {
            $this->assertStringContainsString('target="_blank"', $tag);
            $this->assertStringContainsString('rel="noopener"', $tag);
        }
    }
}
