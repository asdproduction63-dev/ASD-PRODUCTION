<?php

namespace Tests\Feature;

use Database\Seeders\ServiceProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivateClassRequestTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/belajar-yuk/kelas-private';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\RedirectToBelajarYukSites::class); // halaman kelas lama tetap diuji
        $this->seed(ServiceProjectSeeder::class);
    }

    private function valid(array $overrides = []): array
    {
        return $overrides + [
            'subject' => 'Matematika',
            'subject_other' => '',
            'level' => 'SMP',
            'region' => 'Ciputat, Tangerang Selatan',
            'student_name' => 'Raka Pratama',
            'home_address' => 'Jl. Melati No. 12, RT 03/RW 05',
            'requester_name' => 'Ibu Dewi',
            'whatsapp' => '0812 3456 7890',
            'email' => '',
            'preferred_days' => ['Rabu', 'Senin'],
            'preferred_time' => 'Sore (15.00–18.00)',
            'notes' => '',
        ];
    }

    public function test_page_shows_form_with_all_prd_fields(): void
    {
        $html = $this->get(self::URL)
            ->assertOk()
            ->assertSee('<title>Kelas Private ke Rumah | Belajar Yuk!! | ASD Production</title>', false)
            ->assertSee('tidak pernah ditampilkan ke publik')
            ->getContent();
        $form = strstr(substr($html, strpos($html, 'action="'.route('courses.private.store').'"')), '</form>', true);

        foreach (['subject', 'subject_other', 'level', 'region', 'student_name', 'home_address', 'requester_name', 'whatsapp', 'email', 'preferred_time', 'notes'] as $field) {
            $this->assertStringContainsString('name="'.$field.'"', $form, $field);
        }
        $this->assertSame(7, substr_count($form, 'name="preferred_days[]"'));
        $this->assertSame(6, substr_count($form, 'type="radio" name="subject"'));
        $this->assertStringContainsString('name="_token"', $form);
    }

    public function test_valid_request_prepares_whatsapp_message_with_ordered_schedule(): void
    {
        $this->from(self::URL)->post(self::URL, $this->valid())
            ->assertRedirect(route('courses.private').'#ajukan')
            ->assertSessionHasNoErrors();

        $wa = rawurldecode(session('private_ready')['whatsapp_url']);
        $this->assertStringContainsString('mengajukan kelas private Belajar Yuk!! ke rumah', $wa);
        $this->assertStringContainsString('Nama siswa: Raka Pratama', $wa);
        $this->assertStringContainsString('Mata pelajaran: Matematika', $wa);
        $this->assertStringContainsString('Alamat: Jl. Melati No. 12, RT 03/RW 05', $wa);
        $this->assertStringContainsString('Preferensi jadwal: Senin, Rabu · Sore (15.00–18.00)', $wa); // urut hari
        $this->assertStringNotContainsString('Email:', $wa);

        $this->get(self::URL)->assertSee('Kirim pengajuan lewat WhatsApp');
    }

    public function test_quick_whatsapp_path_with_template_is_offered(): void
    {
        $html = $this->get(self::URL)->assertOk()->getContent();

        $this->assertStringContainsString('Jalur cepat lewat WhatsApp', $html);
        $this->assertStringContainsString('https://wa.me/6287716873163?text='.rawurlencode("Halo Kak Alif, saya ingin mengajukan kelas private Belajar Yuk!! ke rumah.\nNama siswa: \nJenjang: "), $html);
        $this->assertStringContainsString('chat 0877-1687-3163', $html);
    }

    public function test_confirmation_previews_the_exact_whatsapp_message_with_copy(): void
    {
        $this->from(self::URL)->post(self::URL, $this->valid());
        $ready = session('private_ready');

        $html = $this->get(self::URL)->assertOk()->getContent();
        $this->assertStringContainsString('Pesan yang akan dikirim', $html);
        $this->assertStringContainsString('Salin pesan', $html);
        // Pratinjau sama persis dengan isi tautan WhatsApp
        $this->assertSame($ready['message'], rawurldecode(substr($ready['whatsapp_url'], strpos($ready['whatsapp_url'], '?text=') + 6)));
        $this->assertStringContainsString(e("Nama siswa: Raka Pratama\nJenjang: SMP"), $html);
        $this->assertStringContainsString('kirim ke 0877-1687-3163', $html);
    }

    public function test_other_subject_requires_free_text(): void
    {
        $this->from(self::URL)->post(self::URL, $this->valid(['subject' => 'Lainnya']))
            ->assertSessionHasErrors(['subject_other' => 'Tuliskan mata pelajaran yang diinginkan.']);

        $this->from(self::URL)->post(self::URL, $this->valid(['subject' => 'Lainnya', 'subject_other' => 'Bahasa Arab']))
            ->assertSessionHasNoErrors();
        $this->assertStringContainsString('Mata pelajaran: Bahasa Arab', rawurldecode(session('private_ready')['whatsapp_url']));
    }

    public function test_required_fields_are_validated(): void
    {
        $this->from(self::URL)->post(self::URL, ['preferred_days' => ['Libur']])
            ->assertRedirect(route('courses.private').'#ajukan')
            ->assertSessionHasErrors([
                'subject' => 'Pilih mata pelajaran.',
                'level' => 'Pilih jenjang siswa.',
                'region',
                'student_name' => 'Nama siswa wajib diisi.',
                'home_address' => 'Alamat rumah wajib diisi untuk kunjungan guru.',
                'requester_name',
                'whatsapp' => 'Nomor WhatsApp wajib diisi untuk tindak lanjut.',
                'preferred_days.0' => 'Pilih hari dari daftar.',
                'preferred_time' => 'Pilih waktu belajar.',
            ]);
    }

    public function test_errors_and_old_input_are_restored_including_checkboxes(): void
    {
        $this->from(self::URL)->post(self::URL, $this->valid(['whatsapp' => 'abc']));

        $html = $this->get(self::URL)->assertOk()->getContent();
        $this->assertStringContainsString('Nomor WhatsApp hanya boleh berisi angka', $html);
        $this->assertStringContainsString('value="Raka Pratama"', $html);
        $this->assertMatchesRegularExpression('#value="Rabu" class="peer sr-only"[\s\S]*?checked#', $html);
    }

    public function test_honeypot_and_rate_limit(): void
    {
        $this->from(self::URL)->post(self::URL, $this->valid(['website' => 'spam']))->assertSessionHasErrors('website');

        foreach (range(1, 4) as $i) {
            $this->from(self::URL)->post(self::URL, $this->valid())->assertRedirect();
        }
        $this->from(self::URL)->post(self::URL, $this->valid())->assertRedirect(route('courses.private').'#ajukan')->assertSessionHas('form_failure');
    }

    public function test_entry_points_link_to_private_page_and_topbar_marks_belajar_yuk(): void
    {
        $private = 'href="'.route('courses.private').'"';
        $this->get('/layanan/belajar-yuk')->assertOk()->assertSee('href="'.\App\Support\BelajarYukLinks::NGAJI.'"', false);
        $this->get('/belajar-yuk/kelas')->assertOk()->assertSee($private, false);
        $this->get('/belajar-yuk/kelas/iqro-anak')->assertOk()->assertSee($private, false);

        $html = $this->get(self::URL)->getContent();
        $topbar = TopbarNavigationTest::topbarOf($html);
        $this->assertMatchesRegularExpression('#aria-current="page"[\s\S]*?Belajar Yuk!!</span>#', $topbar);
    }
}
