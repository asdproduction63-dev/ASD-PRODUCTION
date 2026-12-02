<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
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

    public function test_featured_projects_are_grouped_and_hide_drafts(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Identitas Kedai Kopi Nusantara')
            ->assertSee('Wisuda Angkatan 2025')
            ->assertSee('id="panel-desain-grafis"', false)
            ->assertDontSee('Toko Online Kerajinan Rotan')       // status draft
            ->assertDontSee('Undangan Pernikahan Minimalis');    // bukan karya pilihan
    }

    public function test_home_reflects_database_changes(): void
    {
        Service::where('slug', 'fotografi')->update(['is_active' => false]);
        Project::where('slug', 'identitas-kedai-kopi-nusantara')->update(['status' => Project::STATUS_DRAFT]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="panel-fotografi"', false)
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
            ->assertSee('href="#karya"', false)
            ->assertSee('#kontak', false)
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
