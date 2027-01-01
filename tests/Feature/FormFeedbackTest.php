<?php

namespace Tests\Feature;

use App\Support\FormFailures;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Tests\TestCase;

/**
 * Konfirmasi & pesan gagal pada ketiga formulir publik.
 */
class FormFeedbackTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\RedirectToBelajarYukSites::class); // halaman kelas lama tetap diuji
        $this->seed(ServiceProjectSeeder::class);
    }

    private function contact(array $overrides = []): array
    {
        return $overrides + ['name' => 'Budi', 'email' => 'budi@example.com', 'message' => 'Ingin membuat logo usaha.'];
    }

    public function test_rate_limit_returns_to_form_with_input_and_clear_message(): void
    {
        foreach (range(1, 5) as $i) {
            $this->from('/kontak')->post('/kontak', $this->contact());
        }

        $this->from('/kontak')->post('/kontak', $this->contact(['name' => 'Budi Kelima']))
            ->assertRedirect(route('contact').'#kontak')
            ->assertSessionHas('form_failure', fn ($m) => str_contains($m, 'Terlalu banyak kiriman') && str_contains($m, 'detik'))
            ->assertSessionHasInput('name', 'Budi Kelima');

        $this->get('/kontak')
            ->assertSee('Formulir belum terkirim')
            ->assertSee('Terlalu banyak kiriman dalam waktu singkat.')
            ->assertSee('value="Budi Kelima"', false);
    }

    public function test_rate_limit_on_private_form_keeps_checkbox_input(): void
    {
        $data = ['subject' => 'IPA', 'level' => 'SD', 'region' => 'Depok', 'student_name' => 'Ani', 'home_address' => 'Jl. Kenanga 5 RT 1',
            'requester_name' => 'Pak Budi', 'whatsapp' => '081234567890', 'preferred_days' => ['Sabtu'], 'preferred_time' => 'Pagi (08.00–11.00)'];
        foreach (range(1, 5) as $i) {
            $this->from('/belajar-yuk/kelas-private')->post('/belajar-yuk/kelas-private', $data);
        }

        $this->post('/belajar-yuk/kelas-private', $data)
            ->assertRedirect(route('courses.private').'#ajukan')
            ->assertSessionHas('form_failure');

        $this->get('/belajar-yuk/kelas-private')
            ->assertSee('Formulir belum terkirim')
            ->assertSee('value="Ani"', false);
    }

    public function test_expired_session_restores_input_with_message(): void
    {
        $request = Request::create('/belajar-yuk/kelas/iqro-anak/daftar', 'POST', [
            '_token' => 'kedaluwarsa', 'student_name' => 'Zahra', 'website' => '',
        ]);
        $route = app('router')->getRoutes()->match($request);
        $request->setRouteResolver(fn () => $route);
        $request->setLaravelSession(app('session.store'));

        $response = FormFailures::render(new TokenMismatchException, $request);

        $this->assertNotNull($response);
        $this->assertSame(route('courses.show', 'iqro-anak').'#daftar', $response->getTargetUrl());
        $this->assertStringContainsString('sesi keamanannya kedaluwarsa', session('form_failure'));
        $this->assertSame('Zahra', session('_old_input.student_name'));
        $this->assertNull(session('_old_input._token'));
    }

    public function test_other_requests_are_not_touched(): void
    {
        $this->assertNull(FormFailures::render(new TokenMismatchException, Request::create('/kontak', 'GET')));
        $this->getJson('/api/layanan')->assertOk();
    }

    public function test_success_panels_take_focus_and_offer_a_reset(): void
    {
        $this->from('/kontak')->post('/kontak', $this->contact());
        $this->get('/kontak')
            ->assertSee('role="status" tabindex="-1"', false)
            ->assertSee('Tulis pesan lain');

        $this->from('/belajar-yuk/kelas/iqro-anak')->post('/belajar-yuk/kelas/iqro-anak/daftar', [
            'student_name' => 'Zahra', 'email' => 'z@example.com', 'phone' => '081234567890', 'level' => 'Anak',
        ]);
        $this->get('/belajar-yuk/kelas/iqro-anak')
            ->assertSee('Daftarkan peserta lain')
            ->assertSee('href="'.route('courses.show', 'iqro-anak').'#daftar"', false);
    }

    public function test_every_confirmation_previews_the_exact_whatsapp_message(): void
    {
        $cases = [
            ['/kontak', '/kontak', $this->contact(), 'contact_ready'],
            ['/belajar-yuk/kelas/iqro-anak', '/belajar-yuk/kelas/iqro-anak/daftar',
                ['student_name' => 'Zahra', 'email' => 'z@example.com', 'phone' => '081234567890', 'level' => 'Anak'], 'registration_ready'],
            ['/belajar-yuk/kelas-private', '/belajar-yuk/kelas-private',
                ['subject' => 'IPA', 'level' => 'SD', 'region' => 'Depok', 'student_name' => 'Ani', 'home_address' => 'Jl. Kenanga 5 RT 1',
                    'requester_name' => 'Pak Budi', 'whatsapp' => '081234567890', 'preferred_days' => ['Sabtu'], 'preferred_time' => 'Pagi (08.00–11.00)'], 'private_ready'],
        ];

        foreach ($cases as [$page, $action, $data, $key]) {
            $this->from($page)->post($action, $data)->assertSessionHasNoErrors();
            $ready = session($key);
            $text = rawurldecode(substr($ready['whatsapp_url'], strpos($ready['whatsapp_url'], '?text=') + 6));

            $this->assertSame($text, $ready['message'], $page);
            $this->get($page)
                ->assertSee('Pesan yang akan dikirim')
                ->assertSee('Salin pesan')
                ->assertSee(e($ready['message']), false);
        }
    }

    public function test_error_summary_links_to_each_invalid_field(): void
    {
        $this->from('/belajar-yuk/kelas-private')->post('/belajar-yuk/kelas-private', ['subject' => 'IPA']);

        $html = $this->get('/belajar-yuk/kelas-private')->assertOk()->getContent();
        foreach (['pv-level', 'pv-region', 'pv-student_name', 'pv-home_address', 'pv-whatsapp', 'pv-preferred_days', 'pv-preferred_time'] as $id) {
            $this->assertStringContainsString('<a href="#'.$id.'"', $html);
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
        $this->assertStringNotContainsString('<a href="#pv-subject"', $html);
    }
}
