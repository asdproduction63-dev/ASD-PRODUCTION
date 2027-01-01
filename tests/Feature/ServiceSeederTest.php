<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LiveWebsiteSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_four_active_services_in_order_with_page_content(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->assertSame(
            ['belajar-yuk', 'desain-grafis', 'pembuatan-website', 'fotografi'],
            Service::active()->pluck('slug')->all(),
        );
        $this->assertTrue(Service::all()->every(fn (Service $s) => $s->page_content !== null && $s->highlights !== null));
        $this->assertSame(0, Project::count());
    }

    public function test_rerun_keeps_admin_edits_and_only_fills_empty_columns(): void
    {
        $this->seed(ServiceSeeder::class);
        $service = Service::where('slug', 'fotografi')->first();
        $service->update(['name' => 'Fotografi Profesional', 'is_active' => false, 'page_content' => null]);

        $this->seed(ServiceSeeder::class);
        $service->refresh();

        $this->assertSame(4, Service::count());
        $this->assertSame('Fotografi Profesional', $service->name);
        $this->assertFalse($service->is_active);
        $this->assertNotNull($service->page_content); // kolom kosong diisi lagi
    }

    public function test_database_seeder_skips_demo_projects_in_production(): void
    {
        $this->app['env'] = 'production';
        $this->artisan('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true])->assertSuccessful();

        $this->assertSame(4, Service::count());
        // Hanya 5 karya website asli; tidak ada karya contoh fiktif.
        $this->assertSame(['belajaryuk-akademik', 'buku-ngaji-digital-belajar-yuk', 'butik-online-yarka', 'system-erp', 'tpq-monitor'], Project::orderBy('slug')->pluck('slug')->all());
    }

    public function test_database_seeder_adds_demo_projects_outside_production(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, Service::count());
        $this->assertSame(14 + 5, Project::count());
    }

    public function test_migration_moves_buku_ngaji_to_its_new_address(): void
    {
        $this->seed(LiveWebsiteSeeder::class);
        $project = Project::where('slug', 'buku-ngaji-digital-belajar-yuk')->firstOrFail();
        $project->update(['live_url' => 'https://belajaryuk-kdba.vercel.app/']);

        (require database_path('migrations/2026_12_31_090000_update_buku_ngaji_live_url.php'))->up();

        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee('href="https://by-digital.asdcorp.id/"', false)
            ->assertDontSee('belajaryuk-kdba.vercel.app');
    }

    public function test_migration_updates_service_texts_and_akademik_address_only(): void
    {
        $this->seed(DatabaseSeeder::class);
        $services = fn () => Service::orderBy('id')->get()->map->only(['slug', 'name', 'short_description', 'page_content'])->all();
        $fresh = $services();
        $akademik = Project::where('slug', 'belajaryuk-akademik')->firstOrFail();
        $migration = require database_path('migrations/2027_01_01_090000_update_service_texts_and_akademik_url.php');

        $migration->down(); // kembali ke teks lama
        $this->assertStringContainsString('bersama kamu', json_encode($services()));
        $this->assertSame('https://belajaryukakademik.vercel.app/', $akademik->fresh()->live_url);
        Service::where('slug', 'fotografi')->update(['short_description' => 'Diubah admin']);

        $migration->up();
        $migration->up(); // aman diulang
        $fresh = array_map(fn ($s) => $s['slug'] === 'fotografi' ? ['short_description' => 'Diubah admin'] + $s : $s, $fresh);
        $this->assertEquals($fresh, $services());
        $this->assertDoesNotMatchRegularExpression('/\bkamu\b|rumahmu|masukanmu|domainmu|pilihanmu|—/iu', json_encode($services(), JSON_UNESCAPED_UNICODE));
        $this->assertSame('https://by-akademik.asdcorp.id/', $akademik->fresh()->live_url);
    }

    public function test_migration_adds_system_erp_without_touching_other_works(): void
    {
        $migration = require database_path('migrations/2026_12_31_100000_add_system_erp_project.php');
        $migration->up(); // database baru tanpa layanan: dilewati, nanti diisi seeder
        $this->assertSame(0, Project::count());

        $this->seed(LiveWebsiteSeeder::class);
        Project::where('slug', 'system-erp')->delete();
        Project::where('slug', 'tpq-monitor')->update(['title' => 'Judul ubahan admin']);
        $migration->up();

        $this->assertSame(5, Project::count());
        $this->assertSame('Judul ubahan admin', Project::where('slug', 'tpq-monitor')->value('title'));
        $this->get(route('projects.show', 'system-erp'))
            ->assertOk()
            ->assertSee('System ERP')
            ->assertSee('href="https://erp.aftech.co.id/"', false);
    }

    public function test_live_websites_are_featured_and_link_to_the_live_site(): void
    {
        $this->seed(LiveWebsiteSeeder::class);
        $this->seed(LiveWebsiteSeeder::class); // aman diulang

        $this->assertSame(5, Project::count());
        $this->assertTrue(Project::all()->every(fn (Project $p) => $p->is_featured && $p->isPubliclyVisible()
            && $p->service->slug === 'pembuatan-website'));

        $this->get(route('projects.show', 'tpq-monitor'))
            ->assertOk()
            ->assertSee('href="https://monitoring-tpq.vercel.app/"', false)
            ->assertSee('Buka situsnya');

        // Semua situs: sampul logo di kartu, tangkapan layar di galeri (TPQ & Buku Ngaji: 5, nama santri disamarkan); berkasnya ada di public/.
        foreach (['butik-online-yarka' => 3, 'buku-ngaji-digital-belajar-yuk' => 5, 'belajaryuk-akademik' => 3, 'tpq-monitor' => 5, 'system-erp' => 6] as $slug => $screens) {
            $project = Project::where('slug', $slug)->first();
            $this->assertSame($screens, $project->images()->count(), $slug);
            foreach ([$project->cover_image_path, ...$project->images->pluck('public_watermark_path')] as $path) {
                $this->assertFileExists(public_path($path));
            }
        }
        $this->get(route('projects.show', 'butik-online-yarka'))
            ->assertSeeInOrder(['images/projects/yarka/beranda.jpg', 'images/projects/yarka/katalog.jpg', 'images/projects/yarka/produk.jpg']);
    }
}
