<?php

use App\Http\Controllers\Admin\BelajarYukReviewController;
use App\Http\Controllers\BelajarYukController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BrandStoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseMaterialController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyCoursesController;
use App\Http\Controllers\ParticipantLoginController;
use App\Http\Controllers\ParticipantLogoutController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PrivacyPolicyController;
use App\Http\Controllers\PrivateClassController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Middleware\RedirectToBelajarYukSites;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/karya', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/karya/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/produk', ProductController::class)->name('products.index');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('blog.show');

Route::get('/cerita-brand', [BrandStoryController::class, 'show'])->name('brand.story');

Route::get('/belajar-yuk', BelajarYukController::class)->name('belajar-yuk');
Route::middleware('guest')->group(function () {
    Route::get('/belajar-yuk/masuk', [ParticipantLoginController::class, 'show'])->name('participant.login');
    Route::post('/belajar-yuk/masuk', [ParticipantLoginController::class, 'store'])->middleware('throttle:10,1')->name('participant.login.store');
});
Route::post('/belajar-yuk/keluar', ParticipantLogoutController::class)->middleware('throttle:10,1')->name('participant.logout');
// Area peserta (wajib login sebagai peserta)
Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/belajar-yuk/kelas-saya', MyCoursesController::class)->name('participant.courses');
    Route::get('/belajar-yuk/kelas-saya/{slug}/materi', [CourseMaterialController::class, 'index'])
        ->where('slug', '[a-z0-9-]+')->name('participant.materials');
    Route::get('/belajar-yuk/kelas-saya/{slug}/materi/{material}', [CourseMaterialController::class, 'show'])
        ->where(['slug' => '[a-z0-9-]+', 'material' => '[0-9]+'])->name('participant.materials.show');
    // File materi: hanya lewat tautan bertanda tangan yang kedaluwarsa (middleware signed).
    Route::get('/belajar-yuk/kelas-saya/{slug}/materi/{material}/berkas', [CourseMaterialController::class, 'file'])
        ->where(['slug' => '[a-z0-9-]+', 'material' => '[0-9]+'])
        ->middleware(['signed', 'throttle:30,1'])->name('participant.materials.file');
});
// Halaman kelas dialihkan ke by-akademik dan by-agama; kelas dan jadwal asli ada di sana.
Route::get('/belajar-yuk/kelas', [CourseController::class, 'index'])->middleware(RedirectToBelajarYukSites::class)->name('courses.index');
Route::get('/belajar-yuk/kelas-private', [PrivateClassController::class, 'show'])->middleware(RedirectToBelajarYukSites::class)->name('courses.private');
Route::post('/belajar-yuk/kelas-private', [PrivateClassController::class, 'store'])->middleware('throttle:5,1')->name('courses.private.store');
Route::get('/belajar-yuk/kelas/{slug}', [CourseController::class, 'show'])->middleware(RedirectToBelajarYukSites::class)->where('slug', '[a-z0-9-]+')->name('courses.show');
Route::post('/belajar-yuk/kelas/{slug}/daftar', [CourseController::class, 'register'])
    ->where('slug', '[a-z0-9-]+')->middleware('throttle:5,1')->name('courses.register');

Route::get('/kontak', [ContactController::class, 'show'])->name('contact');

Route::get('/kebijakan-privasi', PrivacyPolicyController::class)->defaults('locale', 'id')->name('privacy.id');
Route::get('/privacy-policy', PrivacyPolicyController::class)->defaults('locale', 'en')->name('privacy.en');

// Pratinjau panel admin (DATA TIRUAN, belum ada login): TIDAK didaftarkan di produksi.
// Login admin menyusul di task backend; setelah itu rute ini dipindah ke balik middleware auth.
if (! app()->isProduction()) {
    Route::get('/admin/belajar-yuk', BelajarYukReviewController::class)->name('admin.belajar-yuk');
}

// Maksimal 5 kiriman formulir per menit per IP.
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
