<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\FormFailures;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Tests\TestCase;

class ParticipantLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_ends_session_and_returns_to_login_with_notice(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['penanda' => 'sesi-lama'])
            ->post('/belajar-yuk/keluar')
            ->assertRedirect(route('participant.login'))
            ->assertSessionMissing('penanda')
            ->assertSessionHas('logout_notice');

        $this->assertGuest();
    }

    public function test_logout_notice_is_shown_on_login_page(): void
    {
        $this->post('/belajar-yuk/keluar');

        $this->get('/belajar-yuk/masuk')->assertSee('Kamu sudah keluar dari area belajar.');
    }

    public function test_logout_regenerates_csrf_token(): void
    {
        $this->withSession(['_token' => 'token-lama'])->post('/belajar-yuk/keluar', ['_token' => 'token-lama']);

        $this->assertNotSame('token-lama', session()->token());
    }

    public function test_logout_only_accepts_post(): void
    {
        $this->get('/belajar-yuk/keluar')->assertStatus(405);
    }

    public function test_expired_csrf_token_returns_to_page_with_message(): void
    {
        $request = Request::create('/belajar-yuk/keluar', 'POST', ['_token' => 'kedaluwarsa']);
        $request->headers->set('referer', url('/belajar-yuk/kelas-saya'));
        $route = app('router')->getRoutes()->match($request);
        $request->setRouteResolver(fn () => $route);
        $request->setLaravelSession(app('session.store'));

        $response = FormFailures::render(new TokenMismatchException, $request);

        $this->assertSame(url('/belajar-yuk/kelas-saya'), $response->getTargetUrl());
        $this->assertStringContainsString('Tekan Keluar sekali lagi', session('form_failure'));

        // Referer dari situs lain tidak diikuti
        $request->headers->set('referer', 'https://contoh-luar.test/x');
        $this->assertSame(route('belajar-yuk'), FormFailures::render(new TokenMismatchException, $request)->getTargetUrl());
    }

    public function test_participant_pages_show_logout_button(): void
    {
        $this->seed(\Database\Seeders\DemoParticipantSeeder::class);
        $raka = User::where('email', \App\Support\MockParticipant::participant()['email'])->sole();

        foreach (['/belajar-yuk/kelas-saya', '/belajar-yuk/kelas-saya/matematika-smp/materi'] as $page) {
            $this->actingAs($raka)->get($page)
                ->assertSee('action="'.route('participant.logout').'"', false)
                ->assertSee('name="_token"', false)
                ->assertSee('Keluar');
        }
    }
}
