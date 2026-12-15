<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\MockParticipant;
use Database\Seeders\DemoParticipantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParticipantLayoutTest extends TestCase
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

    public function test_all_participant_pages_share_the_learning_area_layout(): void
    {
        $pages = [
            '/belajar-yuk/kelas-saya' => 200,
            '/belajar-yuk/kelas-saya/ipa-smp/materi' => 200,
            '/belajar-yuk/kelas-saya/matematika-smp/materi/1' => 200,
            '/belajar-yuk/kelas-saya/tajwid-remaja/materi' => 403,
        ];

        foreach ($pages as $page => $status) {
            $this->actingAs($this->raka)->get($page)
                ->assertStatus($status)
                ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
                ->assertDontSee('Pratinjau area peserta')
                ->assertSee('<nav aria-label="Area belajar"', false)
                ->assertSee('>RP</span>', false)
                ->assertSee('data-session-status="active"', false)
                ->assertSee('action="'.route('participant.logout').'"', false)
                ->assertSee('| Area Belajar | ASD Production</title>', false);
        }
    }

    public function test_navigation_lists_only_active_classes_from_database_and_marks_current_page(): void
    {
        $html = $this->actingAs($this->raka)->get('/belajar-yuk/kelas-saya/ipa-smp/materi')->getContent();
        preg_match('#<nav aria-label="Area belajar".*?</nav>#s', $html, $nav);

        $this->assertStringContainsString(route('participant.materials', 'matematika-smp'), $nav[0]);
        $this->assertStringContainsString(route('participant.materials', 'ipa-smp'), $nav[0]);
        $this->assertStringNotContainsString('tajwid-remaja', $nav[0]);
        $this->assertSame(1, substr_count($nav[0], 'aria-current="page"'));
        $this->assertMatchesRegularExpression('#href="'.preg_quote(route('participant.materials', 'ipa-smp'), '#').'"\s+aria-current="page"#', $nav[0]);
    }

    public function test_session_status_follows_login_and_logout(): void
    {
        $this->travelTo(now()->setTime(19, 5));

        $this->post('/belajar-yuk/masuk', ['email' => MockParticipant::participant()['email'], 'password' => MockParticipant::DEMO_PASSWORD]);

        $this->get('/belajar-yuk/kelas-saya')
            ->assertSee('Masuk sejak 19.05 · keluar otomatis setelah '.config('session.lifetime').' menit tidak aktif')
            ->assertSee('Selamat datang, Raka Pratama!');

        $this->post('/belajar-yuk/keluar');

        $this->get('/belajar-yuk/kelas-saya')->assertRedirect(route('participant.login'));
    }

    public function test_initials_helper(): void
    {
        $this->assertSame('RP', MockParticipant::initials('Raka Pratama'));
        $this->assertSame('A', MockParticipant::initials('  alif '));
    }
}
