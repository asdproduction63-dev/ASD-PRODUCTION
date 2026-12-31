<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceProjectSeeder::class);
    }

    public function test_index_lists_all_active_services_with_links(): void
    {
        $this->get('/layanan')
            ->assertOk()
            ->assertSeeInOrder(['id="desain-grafis"', 'id="pembuatan-website"', 'id="fotografi"', 'Mencari kelas belajar?'], false)
            ->assertSee('href="'.route('belajar-yuk').'"', false)
            ->assertSee('href="'.route('services.show', 'desain-grafis').'"', false);
    }

    public function test_index_shows_what_to_order_and_published_project_count(): void
    {
        $this->get('/layanan')
            ->assertOk()
            ->assertSeeInOrder(['id="desain-grafis"', 'Yang bisa Anda pesan', 'Poster &amp; kemasan', 'Tanya harga', \App\Support\WorkHighlights::DESIGN_SAMPLE], false)
            ->assertSeeInOrder(['id="pembuatan-website"', 'Company profile', 'Lihat 3 karya'], false)
            ->assertSee(rawurlencode('layanan Pembuatan Website dari ASD Production'), false)
            ->assertSee('Apakah konsultasi awal dikenakan biaya?');
    }

    public function test_index_links_to_detail_and_to_works_section(): void
    {
        $url = route('services.show', 'fotografi');

        $this->get('/layanan')
            ->assertOk()
            ->assertSee('href="'.$url.'"', false)
            ->assertSee('href="'.$url.'#karya-layanan"', false);

        $this->get($url)->assertOk()->assertSee('id="karya-layanan"', false);
    }

    public function test_service_tabs_mark_the_current_service(): void
    {
        $html = $this->get('/layanan/pembuatan-website')->assertOk()->getContent();

        $this->assertStringContainsString('aria-label="Navigasi layanan"', $html);
        $this->assertMatchesRegularExpression('#href="'.preg_quote(route('services.show', 'pembuatan-website'), '#').'"\s+aria-current="page"#', $html);
        // Hitung hanya di dalam tab layanan (top bar, footer & breadcrumb punya penanda aktifnya sendiri)
        $tabs = strstr(substr($html, strpos($html, 'aria-label="Navigasi layanan"')), '</nav>', true);
        $this->assertSame(1, substr_count($tabs, 'aria-current="page"'));

        $this->assertMatchesRegularExpression(
            '#href="'.preg_quote(route('services.index'), '#').'"\s+aria-current="page"#',
            $this->get('/layanan')->assertOk()->getContent(),
        );
    }

    public function test_home_leads_to_all_works_of_each_service(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('services.show', 'desain-grafis').'"', false)
            ->assertSee('Semua karya');
        $this->get('/layanan/desain-grafis')->assertOk()->assertSee('id="karya-layanan"', false);
    }

    public function test_show_displays_service_details_and_only_its_published_projects(): void
    {
        $this->get('/layanan/pembuatan-website')
            ->assertOk()
            ->assertSee('<title>Pembuatan Website | ASD Production</title>', false)
            ->assertSee('Website Sekolah Tahfidz Cahaya')
            ->assertSee('Kebutuhan')                              // langkah proses kerja
            ->assertDontSee('Toko Online Kerajinan Rotan')       // draft
            ->assertDontSee('Identitas Kedai Kopi Nusantara');   // layanan lain
    }

    public function test_show_includes_non_featured_published_projects(): void
    {
        $this->get('/layanan/desain-grafis')
            ->assertOk()
            ->assertSee('Undangan Pernikahan Minimalis');
    }

    public function test_show_has_static_deliverables_section(): void
    {
        $this->get('/layanan/pembuatan-website')
            ->assertOk()
            ->assertSee('Panel admin untuk memperbarui konten')
            ->assertDontSee('id="jalur"', false);
    }

    public function test_belajar_yuk_shows_online_and_private_paths_with_whatsapp(): void
    {
        $this->get('/layanan/belajar-yuk')
            ->assertOk()
            ->assertSeeInOrder(['Kelas Online / Kelompok', 'Kelas Private ke Rumah'])
            ->assertSee(rawurlencode('kelas private Belajar Yuk!! ke rumah'), false);
    }

    public function test_belajar_yuk_paths_list_categories_levels_and_anchor(): void
    {
        $this->get('/layanan/belajar-yuk')
            ->assertOk()
            ->assertSee('id="jalur"', false)
            ->assertSee('href="#jalur"', false)
            ->assertSeeInOrder(['id="jalur-online"', 'Agama &amp; Al-Qur&#039;an', 'Tahsin', 'Akademik', 'Matematika'], false)
            ->assertSeeInOrder(['id="jalur-private"', 'Jenjang', 'SMP', 'Mata pelajaran'], false)
            // template pesan WhatsApp untuk pengajuan private memuat isian data siswa
            ->assertSee(rawurlencode("Wilayah: \n"), false);

        // Menu "Belajar Yuk!!" kini menuju beranda Belajar Yuk!! (yang menaut ke kedua jalur)
        $this->get('/')->assertSee('href="'.route('belajar-yuk').'"', false);
    }

    public function test_works_list_has_filter_sort_and_featured_badge(): void
    {
        $html = $this->get('/layanan/desain-grafis')->assertOk()->getContent();

        $this->assertStringContainsString('aria-label="Saring karya"', $html);
        $this->assertStringContainsString('id="urut-karya"', $html);
        // 3 karya pilihan diberi label, 1 karya biasa tidak
        $this->assertSame(3, substr_count($html, '>Pilihan</span>'));
        // semua karya tetap ada di HTML (tanpa JS tetap tampil)
        $this->assertSame(4, substr_count($html, 'x-show="shown('));
    }

    public function test_works_list_renders_every_published_project_for_load_more(): void
    {
        $service = Service::where('slug', 'fotografi')->first();
        \App\Models\Project::factory()->count(8)->for($service)->create();

        $html = $this->get('/layanan/fotografi')->assertOk()->getContent();

        $this->assertSame(11, substr_count($html, 'x-show="shown('));
        $this->assertStringContainsString('Tampilkan lebih banyak', $html);
    }

    public function test_service_without_projects_shows_empty_state_with_actions(): void
    {
        \App\Models\Project::whereHas('service', fn ($q) => $q->where('slug', 'fotografi'))->delete();

        $this->get('/layanan/fotografi')
            ->assertOk()
            ->assertSee('Karya Fotografi segera hadir')
            ->assertSee('Minta contoh karya')
            ->assertDontSee('aria-label="Saring karya"', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('services.show', 'fotografi').'"', false) // layanannya tetap tampil
            ->assertDontSee('Wisuda Angkatan 2025');
    }

    public function test_featured_filter_has_its_own_empty_state(): void
    {
        $this->get('/layanan/desain-grafis')
            ->assertOk()
            ->assertSee('x-show="list.length === 0"', false)
            ->assertSee('Belum ada karya pilihan');
    }

    public function test_services_index_empty_state(): void
    {
        \App\Models\Project::query()->delete();
        Service::query()->delete();

        $this->get('/layanan')
            ->assertOk()
            ->assertSee('Layanan sedang disiapkan')
            ->assertDontSee('aria-label="Navigasi layanan"', false);
    }

    public function test_detail_has_mobile_contact_bar_and_email_with_service_subject(): void
    {
        $html = $this->get('/layanan/fotografi')->assertOk()->getContent();

        $this->assertStringContainsString('Hubungi via WhatsApp', $html);
        $this->assertStringContainsString('aria-label="Kirim email tentang Fotografi"', $html);
        $this->assertStringContainsString('mailto:asdproduction63@gmail.com?subject='.rawurlencode('Tanya layanan Fotografi | ASD Production'), $html);
        // tombol melayang tetap ada untuk desktop, disembunyikan di HP
        $this->assertMatchesRegularExpression('#class="[^"]*max-sm:hidden[^"]*"\s+aria-label="Chat WhatsApp dengan ASD Production"#', $html);
    }

    public function test_other_pages_keep_floating_whatsapp_on_mobile(): void
    {
        $html = $this->get('/layanan')->assertOk()->getContent();

        $this->assertStringContainsString('aria-label="Chat WhatsApp dengan ASD Production"', $html);
        $this->assertStringNotContainsString('max-sm:hidden', $html);
        $this->assertStringNotContainsString('Hubungi via WhatsApp', $html);
    }

    public function test_whatsapp_message_mentions_the_service(): void
    {
        $this->get('/layanan/fotografi')
            ->assertOk()
            ->assertSee(rawurlencode('layanan Fotografi dari ASD Production'), false);
    }

    public function test_unknown_or_inactive_service_returns_404(): void
    {
        $this->get('/layanan/tidak-ada')->assertNotFound();

        Service::where('slug', 'fotografi')->update(['is_active' => false]);
        $this->get('/layanan/fotografi')->assertNotFound();
    }
}
