<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRegistrationRequest;
use App\Support\MockCourses;
use App\Support\MockData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * GET /belajar-yuk/kelas — daftar kelas online Belajar Yuk!! dengan penyaring kategori & jenjang.
     * Penyaring juga bekerja tanpa JavaScript lewat query string (?kategori=akademik&jenjang=SMP),
     * sehingga hasil saringan bisa dibagikan sebagai tautan.
     */
    public function index(Request $request): View
    {
        $brand = MockData::brand();
        $category = MockCourses::categoryFromSlug($request->query('kategori'));
        $level = in_array($request->query('jenjang'), MockCourses::LEVELS, true) ? $request->query('jenjang') : null;

        $courses = array_map(fn (array $course) => MockCourses::present($course), MockCourses::all());

        $categories = [['key' => null, 'slug' => null, 'label' => 'Semua', 'icon' => 'grid', 'count' => count($courses)]];
        foreach (MockCourses::CATEGORIES as $key => $meta) {
            $categories[] = $meta + [
                'key' => $key,
                'count' => count(array_filter($courses, fn ($c) => $c['category'] === $key)),
            ];
        }

        // Hanya jenjang yang benar-benar ada kelasnya, sesuai urutan usia.
        $levels = array_values(array_intersect(MockCourses::LEVELS, array_column($courses, 'level')));

        return view('courses.index', [
            'courses' => $courses,
            'categories' => $categories,
            'levels' => $levels,
            'activeCategory' => $category ? MockCourses::CATEGORIES[$category]['slug'] : null,
            'activeLevel' => $level,
            'privateUrl' => route('courses.private'),
            'whatsappUrl' => MockData::whatsappUrl($brand['whatsapp'], 'Halo Kak Alif, saya ingin bertanya tentang kelas online Belajar Yuk!!.'),
        ]);
    }

    /**
     * POST /belajar-yuk/kelas/{slug}/daftar: memvalidasi formulir pendaftaran kelas.
     *
     * Penyimpanan pendaftaran (tabel enrollments) menyusul di task backend. Sampai saat itu
     * pendaftaran yang valid TIDAK disimpan; pendaftar diarahkan ke langkah terakhir: mengirim
     * data yang sudah tersusun lewat WhatsApp atau email, supaya benar-benar sampai ke admin.
     */
    public function register(CourseRegistrationRequest $request, string $slug): RedirectResponse
    {
        $course = MockCourses::find($slug);
        abort_if($course === null, 404);
        $data = $request->validated();

        $text = implode("\n", array_filter([
            "Halo Kak Alif, saya ingin mendaftar kelas \"{$course['title']}\" Belajar Yuk!!.",
            '',
            "Nama peserta: {$data['student_name']}",
            ! empty($data['guardian_name']) ? "Orang tua/wali: {$data['guardian_name']}" : null,
            "Jenjang: {$data['level']}",
            "Email: {$data['email']}",
            "No. WhatsApp: {$data['phone']}",
            ! empty($data['notes']) ? "Catatan: {$data['notes']}" : null,
        ], fn ($line) => $line !== null));

        return redirect()->to(route('courses.show', $slug).'#daftar')->with('registration_ready', [
            'name' => $data['student_name'],
            'course' => $course['title'],
            'whatsapp_url' => MockData::whatsappUrl(MockData::WHATSAPP, $text),
            'message' => $text, // pratinjau di layar konfirmasi
            'email_url' => MockData::emailUrl("Pendaftaran kelas {$course['title']}: {$data['student_name']}", $text),
        ]);
    }

    /** GET /belajar-yuk/kelas/{slug}: detail satu kelas online beserta kelas lain di kategorinya. */
    public function show(string $slug): View
    {
        $found = MockCourses::find($slug);
        abort_if($found === null, 404);

        $course = MockCourses::present($found);
        $others = array_values(array_filter(MockCourses::all(), fn ($c) => $c['slug'] !== $slug));

        // Kelas terkait: kategori sama dulu, lalu jenjang sama; maksimal 3.
        usort($others, fn ($a, $b) => [$b['category'] === $found['category'], $b['level'] === $found['level']]
            <=> [$a['category'] === $found['category'], $a['level'] === $found['level']]);

        return view('courses.show', [
            'course' => $course,
            'levels' => MockCourses::LEVELS,
            'related' => array_map(fn ($c) => MockCourses::present($c), array_slice($others, 0, 3)),
            'categoryUrl' => route('courses.index', ['kategori' => $course['category_slug']]),
            'privateUrl' => route('courses.private'),
            'askUrl' => MockData::whatsappUrl(
                MockData::brand()['whatsapp'],
                "Halo Kak Alif, saya ingin bertanya tentang kelas \"{$course['title']}\" Belajar Yuk!!.",
            ),
        ]);
    }
}
