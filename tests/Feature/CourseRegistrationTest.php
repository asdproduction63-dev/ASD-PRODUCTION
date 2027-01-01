<?php

namespace Tests\Feature;

use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/belajar-yuk/kelas/tahsin-dewasa';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\RedirectToBelajarYukSites::class); // halaman kelas lama tetap diuji
        $this->seed(ServiceProjectSeeder::class);
    }

    private function valid(array $overrides = []): array
    {
        return $overrides + [
            'student_name' => 'Siti Aminah',
            'guardian_name' => '',
            'email' => 'siti@example.com',
            'phone' => '0812-3456-7890',
            'level' => 'Dewasa',
            'notes' => 'Sudah bisa membaca, ingin memperbaiki makhraj.',
        ];
    }

    public function test_detail_page_shows_registration_form(): void
    {
        $html = $this->get(self::URL)->assertOk()->getContent();
        $form = strstr(substr($html, strpos($html, 'action="'.route('courses.register', 'tahsin-dewasa').'"')), '</form>', true);

        $this->assertStringContainsString('id="daftar"', $html);
        $this->assertStringContainsString('href="#daftar"', $html);
        $this->assertStringContainsString('name="_token"', $form);
        foreach (['student_name', 'guardian_name', 'email', 'phone', 'notes'] as $field) {
            $this->assertStringContainsString('name="'.$field.'"', $form);
        }
        $this->assertSame(5, substr_count($form, 'type="radio" name="level"'));
        // Jenjang kelas ini terpilih lebih dulu
        $this->assertMatchesRegularExpression('#value="Dewasa" class="peer sr-only"[^>]*checked#', $form);
        // Judul berpetik aman di dalam JS
        $this->assertStringContainsString("x-text=\"sending ? 'Memeriksa…' : 'Daftar kelas Tahsin Al-Qur\\u0027an Dewasa'\"", $form);
    }

    public function test_valid_registration_prepares_whatsapp_and_email(): void
    {
        $this->from(self::URL)->post(self::URL.'/daftar', $this->valid())
            ->assertRedirect(route('courses.show', 'tahsin-dewasa').'#daftar')
            ->assertSessionHasNoErrors();

        $ready = session('registration_ready');
        $this->assertSame('Siti Aminah', $ready['name']);
        $this->assertStringContainsString(rawurlencode('mendaftar kelas "Tahsin Al-Qur\'an Dewasa"'), $ready['whatsapp_url']);
        $this->assertStringContainsString(rawurlencode('Nama peserta: Siti Aminah'), $ready['whatsapp_url']);
        $this->assertStringContainsString(rawurlencode('Jenjang: Dewasa'), $ready['whatsapp_url']);
        $this->assertStringNotContainsString(rawurlencode('Orang tua/wali'), $ready['whatsapp_url']);
        $this->assertStringStartsWith('mailto:asdproduction63@gmail.com?subject=', $ready['email_url']);

        $this->get(self::URL)
            ->assertSee('Kirim pendaftaran lewat WhatsApp')
            ->assertDontSee('action="'.route('courses.register', 'tahsin-dewasa').'"', false);
    }

    public function test_required_fields_and_formats_are_validated(): void
    {
        $this->from(self::URL)->post(self::URL.'/daftar', ['student_name' => '', 'email' => 'x', 'phone' => '', 'level' => 'Kuliah'])
            ->assertRedirect(route('courses.show', 'tahsin-dewasa').'#daftar')
            ->assertSessionHasErrors([
                'student_name' => 'Nama peserta wajib diisi.',
                'email' => 'Format email belum benar, contoh: nama@email.com.',
                'phone' => 'Nomor WhatsApp wajib diisi untuk konfirmasi jadwal.',
                'level' => 'Pilih jenjang peserta.',
            ]);
    }

    public function test_errors_and_old_input_are_shown_on_the_form(): void
    {
        $this->from(self::URL)->post(self::URL.'/daftar', $this->valid(['phone' => 'abc']));

        $this->get(self::URL)
            ->assertSee('Nomor WhatsApp hanya boleh berisi angka, spasi, +, atau -, minimal 8 digit.')
            ->assertSee('value="Siti Aminah"', false);
    }

    public function test_guardian_name_is_included_when_filled(): void
    {
        $this->from(self::URL)->post(self::URL.'/daftar', $this->valid(['guardian_name' => 'Bu Rina', 'level' => 'Anak']));

        $this->assertStringContainsString(rawurlencode('Orang tua/wali: Bu Rina'), session('registration_ready')['whatsapp_url']);
    }

    public function test_spam_honeypot_and_unknown_class(): void
    {
        $this->from(self::URL)->post(self::URL.'/daftar', $this->valid(['website' => 'spam']))
            ->assertSessionHasErrors('website');

        $this->post('/belajar-yuk/kelas/tidak-ada/daftar', $this->valid())->assertNotFound();
    }

    public function test_registrations_are_rate_limited(): void
    {
        foreach (range(1, 5) as $i) {
            $this->from(self::URL)->post(self::URL.'/daftar', $this->valid())->assertRedirect();
        }

        $this->from(self::URL)->post(self::URL.'/daftar', $this->valid())->assertRedirect(route('courses.show', 'tahsin-dewasa').'#daftar')->assertSessionHas('form_failure');
    }
}
