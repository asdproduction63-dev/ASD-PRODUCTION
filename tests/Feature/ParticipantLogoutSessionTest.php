<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\MockParticipant;
use App\Support\ParticipantSession;
use Database\Seeders\DemoParticipantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/** Keluar akun benar-benar mengakhiri sesi: tidak ada jalan kembali tanpa login ulang. */
class ParticipantLogoutSessionTest extends TestCase
{
    use RefreshDatabase;

    private User $raka;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-03 10:00:00');
        $this->seed(DemoParticipantSeeder::class);
        $this->raka = User::where('email', MockParticipant::participant()['email'])->sole();
    }

    private function login(bool $remember = false): void
    {
        $this->post('/belajar-yuk/masuk', [
            'email' => $this->raka->email, 'password' => MockParticipant::DEMO_PASSWORD, 'remember' => $remember ? '1' : null,
        ])->assertRedirect(route('participant.courses'));
    }

    public function test_logout_clears_session_data_and_changes_session_id(): void
    {
        $this->login();
        $this->assertNotNull(session(ParticipantSession::LOGIN_AT_KEY));
        $before = session()->getId();

        $this->post('/belajar-yuk/keluar')->assertRedirect(route('participant.login'));

        $this->assertGuest();
        $this->assertNull(session(ParticipantSession::LOGIN_AT_KEY));
        $this->assertNotSame($before, session()->getId());
    }

    public function test_remember_token_is_rotated_and_cookie_removed(): void
    {
        $login = $this->post('/belajar-yuk/masuk', ['email' => $this->raka->email, 'password' => MockParticipant::DEMO_PASSWORD, 'remember' => '1']);
        $cookie = collect($login->headers->getCookies())->first(fn ($c) => str_starts_with($c->getName(), 'remember_web_'));
        $token = $this->raka->fresh()->remember_token;
        $this->assertNotNull($token);
        $this->assertNotNull($cookie);

        // Peramban mengirim balik cookie "Ingat saya" (nilai dari respons sudah terenkripsi)
        $response = $this->withUnencryptedCookie($cookie->getName(), $cookie->getValue())->post('/belajar-yuk/keluar');

        // Token lama di cookie perangkat lain tidak berlaku lagi
        $this->assertNotSame($token, $this->raka->fresh()->remember_token);
        $cleared = array_filter($response->headers->getCookies(), fn ($c) => str_starts_with($c->getName(), 'remember_web_'));
        $this->assertNotEmpty($cleared);
        $this->assertTrue(reset($cleared)->isCleared());
    }

    public function test_protected_pages_and_file_links_require_login_again(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materi/matematika-smp/1.pdf', '%PDF');
        $this->login();
        $fileUrl = URL::temporarySignedRoute('participant.materials.file', now()->addMinutes(30), ['slug' => 'matematika-smp', 'material' => 1]);
        $this->get($fileUrl)->assertOk();

        $this->post('/belajar-yuk/keluar');

        foreach (['/belajar-yuk/kelas-saya', '/belajar-yuk/kelas-saya/matematika-smp/materi', '/belajar-yuk/kelas-saya/matematika-smp/materi/1', $fileUrl] as $url) {
            $this->get($url)->assertRedirect(route('participant.login'));
        }
        $this->getJson('/belajar-yuk/kelas-saya')->assertUnauthorized();
    }

    public function test_logout_response_is_not_cached(): void
    {
        $this->login();

        $this->assertStringContainsString('no-store', $this->post('/belajar-yuk/keluar')->headers->get('Cache-Control'));
    }

    public function test_logout_requires_csrf_protected_post(): void
    {
        $this->login();

        $this->get('/belajar-yuk/keluar')->assertMethodNotAllowed();
        $this->assertAuthenticated();
    }
}
