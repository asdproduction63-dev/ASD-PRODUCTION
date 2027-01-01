<?php

namespace Tests\Feature;

use App\Http\Controllers\ParticipantLoginController;
use App\Models\User;
use App\Support\MockParticipant;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParticipantLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\RedirectToBelajarYukSites::class); // halaman kelas lama tetap diuji
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_login_page_shows_form_with_accessible_fields(): void
    {
        $html = $this->get('/belajar-yuk/masuk')
            ->assertOk()
            ->assertSee('<title>Masuk Area Belajar | Belajar Yuk!! | ASD Production</title>', false)
            ->getContent();

        $this->assertStringContainsString('action="'.route('participant.login.store').'"', $html);
        $this->assertStringContainsString('autocomplete="username"', $html);
        $this->assertStringContainsString('autocomplete="current-password"', $html);
        $this->assertStringContainsString('name="remember"', $html);
        $this->assertStringContainsString('Lupa password?', $html);
        $this->assertStringContainsString('href="'.route('courses.index').'"', $html);
    }

    public function test_invalid_input_is_validated_and_password_is_never_echoed(): void
    {
        $this->from('/belajar-yuk/masuk')->post('/belajar-yuk/masuk', ['email' => 'salah', 'password' => 'pendek'])
            ->assertSessionHasErrors(['email' => 'Format email belum benar, contoh: nama@email.com.', 'password' => 'Password minimal 8 karakter.']);

        $html = $this->get('/belajar-yuk/masuk')->getContent();
        $this->assertStringContainsString('value="salah"', $html);
        $this->assertStringNotContainsString('pendek', $html);
    }

    private function student(array $attributes = []): User
    {
        return User::factory()->create($attributes + ['email' => 'peserta@example.com', 'password' => 'rahasia-sekali']);
    }

    public function test_student_logs_in_with_correct_password(): void
    {
        $user = $this->student(['name' => 'Sinta']);

        $this->post('/belajar-yuk/masuk', ['email' => 'Peserta@Example.com ', 'password' => 'rahasia-sekali'])
            ->assertRedirect(route('participant.courses'))
            ->assertSessionHas('participant_welcome', 'Selamat datang, Sinta!');

        $this->assertAuthenticatedAs($user);
    }

    public function test_session_id_is_regenerated_on_login(): void
    {
        $this->student();
        $this->startSession();
        $before = session()->getId();

        $this->post('/belajar-yuk/masuk', ['email' => 'peserta@example.com', 'password' => 'rahasia-sekali']);

        $this->assertNotSame($before, session()->getId());
    }

    public function test_wrong_password_and_unknown_email_get_the_same_message(): void
    {
        $this->student();
        $message = 'Email atau password salah. Periksa lagi, atau hubungi admin bila lupa password.';

        $this->post('/belajar-yuk/masuk', ['email' => 'peserta@example.com', 'password' => 'salah-sekali'])
            ->assertRedirect(route('participant.login'))
            ->assertSessionHasErrors(['email' => $message]);
        $this->post('/belajar-yuk/masuk', ['email' => 'tidak-ada@example.com', 'password' => 'salah-sekali'])
            ->assertSessionHasErrors(['email' => $message]);

        $this->assertGuest();
        $html = $this->get('/belajar-yuk/masuk')->getContent();
        $this->assertStringNotContainsString('salah-sekali', $html);
        $this->assertStringContainsString('value="tidak-ada@example.com"', $html);
    }

    public function test_admin_accounts_cannot_use_participant_login(): void
    {
        User::factory()->admin()->create(['email' => 'admin@example.com', 'password' => 'rahasia-sekali']);

        $this->post('/belajar-yuk/masuk', ['email' => 'admin@example.com', 'password' => 'rahasia-sekali'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_remember_me_sets_remember_cookie(): void
    {
        $user = $this->student();

        $response = $this->post('/belajar-yuk/masuk', ['email' => 'peserta@example.com', 'password' => 'rahasia-sekali', 'remember' => '1']);

        $this->assertNotNull($user->fresh()->remember_token);
        $this->assertNotEmpty(array_filter($response->headers->getCookies(), fn ($c) => str_starts_with($c->getName(), 'remember_web_')));
    }

    public function test_repeated_failures_lock_the_email_temporarily(): void
    {
        $this->student();
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

        for ($i = 0; $i < ParticipantLoginController::MAX_ATTEMPTS; $i++) {
            $this->post('/belajar-yuk/masuk', ['email' => 'peserta@example.com', 'password' => 'salah-sekali']);
        }

        // Password benar pun ditolak selama terkunci
        $this->post('/belajar-yuk/masuk', ['email' => 'peserta@example.com', 'password' => 'rahasia-sekali'])
            ->assertSessionHasErrors('email');
        $this->assertStringStartsWith('Terlalu banyak percobaan masuk.', session('errors')->first('email'));
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/belajar-yuk/masuk', ['email' => 'peserta@example.com', 'password' => 'rahasia-sekali']);
        $this->assertAuthenticated();
    }

    public function test_logged_in_student_is_sent_from_login_page_to_their_area(): void
    {
        $this->actingAs($this->student())->get('/belajar-yuk/masuk')->assertRedirect(route('participant.courses'));
    }

    public function test_intended_url_is_respected_after_login(): void
    {
        $this->student();
        $this->withSession(['url.intended' => url('/belajar-yuk/kelas-saya/ipa-smp/materi')])
            ->post('/belajar-yuk/masuk', ['email' => 'peserta@example.com', 'password' => 'rahasia-sekali'])
            ->assertRedirect(url('/belajar-yuk/kelas-saya/ipa-smp/materi'));
    }

    public function test_login_is_linked_from_course_detail_page(): void
    {
        // Halaman /belajar-yuk sendiri kini menaut ke situs Belajar Yuk!! Akademik (lihat BelajarYukPageTest).
        $login = 'href="'.route('participant.login').'"';
        $this->get('/belajar-yuk/kelas/iqro-anak')->assertSee($login, false);
    }

    public function test_seeded_demo_account_can_log_in_outside_production(): void
    {
        $this->seed(\Database\Seeders\DemoParticipantSeeder::class);

        $this->get('/belajar-yuk/masuk')
            ->assertSee('data-demo-account', false)
            ->assertSee(MockParticipant::participant()['email']);

        $this->post('/belajar-yuk/masuk', ['email' => MockParticipant::participant()['email'], 'password' => MockParticipant::DEMO_PASSWORD])
            ->assertRedirect(route('participant.courses'));
        $this->assertAuthenticated();
    }

    public function test_demo_account_hint_is_hidden_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->get('/belajar-yuk/masuk')
            ->assertDontSee('data-demo-account', false)
            ->assertDontSee(MockParticipant::DEMO_PASSWORD);
    }
}