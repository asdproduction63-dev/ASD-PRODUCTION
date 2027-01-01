<?php

namespace Tests\Feature;

use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_contact_page_shows_channels_form_and_steps(): void
    {
        $html = $this->get('/kontak')
            ->assertOk()
            ->assertSee('<title>Kontak &amp; Konsultasi | ASD Production</title>', false)
            ->assertSeeInOrder(['WhatsApp', '0877-1687-3163', 'Email', 'Yang sebaiknya disiapkan', 'Minta penawaran'])
            ->assertSeeInOrder(['Setelah Anda menghubungi', 'Ceritakan kebutuhan', 'Ngobrol dan tanya jawab', 'Penawaran dan jadwal'])
            ->assertSee('Konsultasi awal gratis.')
            ->getContent();

        $this->assertStringContainsString('<div id="kontak"', $html);
        $this->assertStringContainsString('action="'.route('contact.store').'"', $html);
        $this->assertStringContainsString('href="'.\App\Support\BelajarYukLinks::NGAJI.'"', $html);
        $this->assertStringContainsString('href="'.\App\Support\BelajarYukLinks::AKADEMIK.'"', $html);
    }

    public function test_service_can_be_preselected(): void
    {
        $this->get('/kontak?layanan=desain-grafis')
            ->assertOk()
            ->assertSee('placeholder="Apa yang ingin dibuat (logo, poster, konten media sosial), untuk usaha apa, dan kapan dibutuhkan."', false);
    }

    public function test_form_errors_return_to_contact_page(): void
    {
        $this->from('/kontak')->post('/kontak', ['name' => ''])
            ->assertRedirect(url('/kontak').'#kontak');

        $this->get('/kontak')->assertSee('Nama wajib diisi.');
    }

    public function test_menu_and_ctas_point_to_contact_page(): void
    {
        $contact = 'href="'.route('contact').'"';

        $html = $this->get('/kontak')->getContent();
        $topbar = TopbarNavigationTest::topbarOf($html);
        $this->assertStringContainsString($contact.' @click="open = false"', $topbar);
        $this->assertMatchesRegularExpression('#aria-current="page"[\s\S]*?Kontak</span>#', $topbar);

        $this->get('/layanan')->assertSee($contact, false);
        $this->get('/layanan/fotografi')->assertSee('href="'.route('contact', ['layanan' => 'fotografi']).'#kontak"', false);
        $this->get('/cerita-brand')->assertSee('href="'.route('contact').'#kontak"', false);
    }
}
