<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use App\Support\MockCourses;
use App\Support\WorkHighlights;
use Database\Seeders\LiveWebsiteSeeder;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_home_shows_owner_and_brand_name(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Alif Septiandy David')
            ->assertSee('ASD Production');
    }

    public function test_home_shows_four_services_in_order(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Belajar Yuk!!', 'Desain Grafis', 'Pembuatan Website', 'Fotografi']);
    }

    public function test_works_come_from_different_services_and_hide_drafts(): void
    {
        $works = WorkHighlights::pick(4);
        $services = Project::whereIn('slug', array_column($works, 'slug'))->pluck('service_id')->unique();
        $this->assertCount(4, $services);

        $response = $this->get('/')->assertOk()->assertSee('id="karya"', false);
        foreach ($works as $work) {
            $response->assertSee('href="'.$work['url'].'"', false);
        }
        $response
            ->assertDontSee('Toko Online Kerajinan Rotan')       // status draft
            ->assertDontSee('Undangan Pernikahan Minimalis');    // bukan karya pilihan
    }

    public function test_preferred_works_come_first_and_samples_carry_a_notice(): void
    {
        $this->seed(LiveWebsiteSeeder::class);

        $this->assertSame(
            ['system-erp', 'tpq-monitor', 'butik-online-yarka', 'buku-ngaji-digital-belajar-yuk'],
            array_column(WorkHighlights::pick(4), 'slug'),
        );

        foreach (collect(WorkHighlights::pick(50))->keyBy('slug') as $slug => $work) {
            $this->assertSame(WorkHighlights::notice($slug), $work['notice']);
        }
        $this->assertSame(WorkHighlights::DESIGN_SAMPLE, WorkHighlights::notice('identitas-kedai-kopi-nusantara'));
        $this->assertSame(WorkHighlights::AI_SAMPLE, WorkHighlights::notice('wisuda-angkatan-2025'));
        $this->get('/')->assertSee(WorkHighlights::DESIGN_SAMPLE)->assertSee(WorkHighlights::AI_SAMPLE);
    }

    public function test_course_prices_are_asked_to_admin(): void
    {
        foreach (['iqro-anak', 'matematika-sd', 'tahsin-dewasa'] as $slug) {
            $course = MockCourses::find($slug);
            $ask = MockCourses::askLinks($course['title']);
            $this->get('/')->assertSeeInOrder([$course['title'], 'Tanya harga:', $ask['whatsapp'], $ask['email']]);
        }
    }

    public function test_home_reflects_database_changes(): void
    {
        Service::where('slug', 'fotografi')->update(['is_active' => false]);
        Project::where('slug', 'identitas-kedai-kopi-nusantara')->update(['status' => Project::STATUS_DRAFT]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('href="'.route('services.show', 'fotografi').'"', false)
            ->assertDontSee('Identitas Kedai Kopi Nusantara');
    }

    public function test_home_still_renders_with_empty_database(): void
    {
        Project::query()->delete();
        Service::query()->delete();

        $this->get('/')
            ->assertOk()
            ->assertSee('Alif Septiandy David')
            ->assertDontSee('id="karya"', false);
    }

    public function test_portfolio_and_contact_buttons_are_present(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('portfolio.index').'"', false)
            ->assertSee('href="'.route('contact').'#kontak"', false)
            ->assertSee('https://wa.me/6287716873163?text=', false)
            ->assertSee('aria-label="Chat WhatsApp dengan ASD Production"', false)
            ->assertSee('mailto:asdproduction63@gmail.com?subject=', false);
    }

    public function test_service_cards_link_to_service_pages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('services.show', 'fotografi').'"', false);
    }
}
