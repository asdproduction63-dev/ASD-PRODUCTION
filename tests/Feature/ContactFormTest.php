<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    private function valid(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '0812 3456 7890',
            'service' => 'pembuatan-website',
            'message' => 'Saya ingin membuat website profil untuk usaha katering.',
        ];
    }

    public function test_home_shows_contact_form_with_all_fields(): void
    {
        $html = $this->get('/kontak')->assertOk()->getContent();
        $form = strstr(substr($html, strpos($html, 'action="'.route('contact.store').'"')), '</form>', true);

        $this->assertStringContainsString('name="_token"', $form);
        foreach (['name', 'email', 'phone', 'service', 'message'] as $field) {
            $this->assertStringContainsString('name="'.$field.'"', $form);
            $this->assertStringContainsString('aria-describedby="contact-'.$field.'-error"', $form);
        }
        $this->assertStringContainsString('type="radio" name="service" value="desain-grafis"', $form);
        $this->assertStringContainsString('x-data="contactForm(', $form);
        $this->assertStringContainsString('novalidate', $html);
    }

    public function test_service_choices_are_radio_cards_for_every_active_service_plus_unsure(): void
    {
        Service::where('slug', 'fotografi')->update(['is_active' => false]);
        $html = $this->get('/kontak')->assertOk()->getContent();

        $this->assertStringContainsString('<legend', $html);
        $this->assertSame(4, substr_count($html, 'type="radio" name="service"')); // 3 aktif + "Belum tahu"
        $this->assertStringContainsString('type="radio" name="service" value=""', $html);
        $this->assertStringNotContainsString('value="fotografi"', $html);
    }

    public function test_service_can_be_preselected_from_query_and_adapts_placeholder(): void
    {
        $html = $this->get('/kontak?layanan=fotografi')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#value="fotografi"\s+class="peer sr-only"\s+x-model="fields.service"\s+checked#', $html);
        $this->assertStringContainsString('placeholder="Jenis sesi foto (produk, acara, potret), lokasi, tanggal, dan perkiraan jumlah foto."', $html);

        // Tanpa pilihan / pilihan tidak dikenal: "Belum tahu" yang terpilih
        $html = $this->get('/kontak?layanan=tidak-ada')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('#value=""\s+class="peer sr-only"\s+x-model="fields.service"\s+checked#', $html);
    }

    public function test_service_page_links_to_form_with_service_selected(): void
    {
        $this->get('/layanan/desain-grafis')
            ->assertOk()
            ->assertSee('href="'.route('contact', ['layanan' => 'desain-grafis']).'#kontak"', false);
    }

    public function test_valid_message_leads_to_prefilled_whatsapp_and_email(): void
    {
        $response = $this->from('/kontak')->post('/kontak', $this->valid());

        $response->assertRedirect(route('contact').'#kontak')->assertSessionHasNoErrors();
        $ready = session('contact_ready');
        $this->assertSame('Budi Santoso', $ready['name']);
        $this->assertStringContainsString(rawurlencode('Halo Kak Alif, saya Budi Santoso.'), $ready['whatsapp_url']);
        $this->assertStringContainsString(rawurlencode('Layanan: Pembuatan Website'), $ready['whatsapp_url']);
        $this->assertStringContainsString(rawurlencode('website profil untuk usaha katering'), $ready['whatsapp_url']);
        $this->assertStringStartsWith('mailto:', $ready['email_url']);

        $this->get('/kontak')
            ->assertSee('Terima kasih,', false)
            ->assertSee('Kirim lewat WhatsApp')
            ->assertDontSee('action="'.route('contact.store').'"', false);
    }

    public function test_optional_fields_can_be_empty(): void
    {
        $this->from('/kontak')->post('/kontak', $this->valid(['phone' => '', 'service' => '']))
            ->assertSessionHasNoErrors();

        $this->assertStringNotContainsString(rawurlencode('Layanan:'), session('contact_ready')['whatsapp_url']);
    }

    public function test_required_fields_and_formats_are_validated(): void
    {
        $this->from('/kontak')->post('/kontak', ['name' => ' ', 'email' => 'bukan-email', 'phone' => 'abc', 'message' => 'pendek'])
            ->assertRedirect(route('contact').'#kontak')
            ->assertSessionHasErrors([
                'name' => 'Nama wajib diisi.',
                'email' => 'Format email belum benar, contoh: nama@email.com.',
                'phone',
                'message' => 'Ceritakan sedikit lebih banyak, minimal 10 karakter.',
            ]);
    }

    public function test_errors_and_old_input_are_shown_on_the_form(): void
    {
        $this->from('/kontak')->post('/kontak', $this->valid(['email' => 'salah']));

        $this->get('/kontak')
            ->assertSee('Format email belum benar, contoh: nama@email.com.')
            ->assertSee('value="Budi Santoso"', false)
            ->assertSee('Ada 1 isian yang perlu diperbaiki:')
            ->assertSee('<a href="#contact-email"', false);
    }

    public function test_too_long_message_and_inactive_service_are_rejected(): void
    {
        Service::where('slug', 'fotografi')->update(['is_active' => false]);

        $this->from('/kontak')->post('/kontak', $this->valid(['message' => str_repeat('a', 2001), 'service' => 'fotografi']))
            ->assertSessionHasErrors(['message', 'service']);
    }

    public function test_spam_honeypot_is_rejected(): void
    {
        $this->from('/kontak')->post('/kontak', $this->valid(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');
    }

    public function test_redirect_never_leaves_the_site(): void
    {
        $this->from('https://situs-lain.example/jebakan')->post('/kontak', $this->valid())
            ->assertRedirect(route('contact').'#kontak');
    }

    public function test_old_home_form_and_links_lead_to_the_contact_page(): void
    {
        $this->get('/?layanan=fotografi')->assertRedirect(route('contact', ['layanan' => 'fotografi']).'#kontak');
        $this->get('/?layanan=tidak-ada')->assertOk();
        $this->from('/')->post('/kontak', $this->valid(['name' => '']))->assertRedirect(route('contact').'#kontak');
    }

    public function test_submissions_are_rate_limited(): void
    {
        foreach (range(1, 5) as $i) {
            $this->from('/kontak')->post('/kontak', $this->valid())->assertRedirect();
        }

        // Kiriman keenam: kembali ke formulir dengan pesan, bukan halaman error 429
        $this->from('/kontak')->post('/kontak', $this->valid())->assertRedirect(route('contact').'#kontak')->assertSessionHas('form_failure');
        $this->postJson('/kontak', $this->valid())->assertStatus(429); // klien JSON tetap 429
    }
}
