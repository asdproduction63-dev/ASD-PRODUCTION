<?php

namespace Tests\Feature;

use App\Support\MockCourses;
use App\Support\MockData;
use App\Support\PrivacyPolicy;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivacyPolicyPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\RedirectToBelajarYukSites::class); // halaman kelas lama tetap diuji
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_both_language_versions_open_and_link_to_each_other(): void
    {
        $this->get('/kebijakan-privasi')->assertOk()
            ->assertSee('<title>Kebijakan Privasi | ASD Production</title>', false)
            ->assertSee('<article lang="id">', false)
            ->assertSee('30 Desember 2026')
            ->assertSee(MockData::EMAIL)
            ->assertSee('href="'.route('privacy.en').'" hreflang="en"', false);

        $this->get('/privacy-policy')->assertOk()
            ->assertSee('<title>Privacy Policy | ASD Production</title>', false)
            ->assertSee('<article lang="en">', false)
            ->assertSee('30 December 2026')
            ->assertSee('href="'.route('privacy.id').'" hreflang="id"', false);
    }

    public function test_both_versions_cover_the_same_sections(): void
    {
        $shape = fn (string $locale) => array_map(
            fn ($s) => [count($s['paragraphs'] ?? []), count($s['items'] ?? []), $s['contact'] ?? false],
            PrivacyPolicy::content($locale)['sections'],
        );

        $this->assertSame($shape('id'), $shape('en'));
    }

    public function test_cookie_duration_follows_session_config(): void
    {
        config(['session.lifetime' => 45]);

        $this->get('/kebijakan-privasi')->assertSee('45 menit tanpa aktivitas');
        $this->get('/privacy-policy')->assertSee('45 minutes without activity');
    }

    public function test_footer_and_data_forms_link_to_the_policy(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $footer = substr($html, strpos($html, '<footer'));
        $this->assertStringContainsString('href="'.route('privacy.id').'"', $footer);
        $this->assertStringContainsString('href="'.route('privacy.en').'"', $footer);

        foreach (['/kontak', '/belajar-yuk/kelas-private', '/belajar-yuk/kelas/'.MockCourses::all()[0]['slug']] as $url) {
            $this->get($url)->assertOk()->assertSee('Cara data ini dipakai dijelaskan di');
        }
    }
}
