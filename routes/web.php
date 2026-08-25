<?php

use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DokumenPpidController;
use App\Http\Controllers\Admin\FormulirController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\KelurahanController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\ManajemenAdminController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PesanMasukController;
use App\Http\Controllers\Admin\PermohonanInfoController;
use App\Http\Controllers\Admin\PejabatController;
use App\Http\Controllers\Admin\SlideBannerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Public\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/visi-misi', [PageController::class, 'visiMisi'])->name('visiMisi');
Route::get('/struktur-organisasi', [PageController::class, 'organisasi'])->name('struktur.organisasi');
Route::get('/daftar-kelurahan', [PageController::class, 'kelurahan'])->name('kelurahan');
Route::get('/layanan-publik', [PageController::class, 'services'])->name('services');
Route::get('/layanan-publik/formulir', [PageController::class, 'formulir'])->name('formulir');
Route::get('/layanan-publik/{slug}', [PageController::class, 'serviceDetail'])->name('service.detail');
Route::redirect('/ppid', '/ppid/profil');
Route::get('/ppid/profil', [PageController::class, 'ppidProfil'])->name('ppid.profil');
Route::get('/ppid/dokumen', [PageController::class, 'ppidDocuments'])->name('ppid.documents');
Route::get('/ppid/permohonan-info', [PageController::class, 'ppidPermohonan'])->name('ppid.permohonan');
Route::post('/ppid/permohonan-info', [PageController::class, 'ppidPermohonanStore'])->name('ppid.permohonan.store');
Route::get('/ppid/cek-status', [PageController::class, 'ppidStatus'])->name('ppid.status');
Route::post('/ppid/cek-status', [PageController::class, 'ppidStatusCheck'])->name('ppid.status.check');
Route::get('/sp4n-lapor', [PageController::class, 'sp4n'])->name('sp4n');
Route::get('/berita', [PageController::class, 'news'])->name('news');
Route::get('/berita/{slug}', [PageController::class, 'newsDetail'])->name('news.detail');
Route::get('/agenda', [PageController::class, 'agenda'])->name('agenda');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');

Route::get('/hubungi-kami', [PageController::class, 'contact'])->name('contact');

Route::post('/api/webhook/google-form', [\App\Http\Controllers\GoogleFormWebhookController::class, 'store'])
    ->name('webhook.google-form');
Route::get('/cek-status-pengaduan', [PageController::class, 'pengaduanStatus'])->name('pengaduan.status');
Route::post('/cek-status-pengaduan', [PageController::class, 'pengaduanStatusCheck'])->name('pengaduan.status.check');
Route::get('/bukti-pengaduan', [PageController::class, 'buktiPengaduan'])->name('bukti.pengaduan');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get('/login', fn () => view('admin.login'))->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.attempt');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Panel (auth required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::middleware('role:admin,super_admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');
    });

    Route::post('/notifications/read', [ActivityLogController::class, 'markRead'])->name('notifications.read');

    // Content modules (admin + super admin); berita also open to role "user".
    Route::middleware('role:admin,super_admin')->group(function () {
        Route::resource('layanan', LayananController::class);
        Route::resource('slide-banner', SlideBannerController::class);
        Route::resource('kelurahan', KelurahanController::class);
        Route::resource('galeri', GaleriController::class);
        Route::resource('agenda', AgendaController::class);
        Route::resource('dokumen-ppid', DokumenPpidController::class);
        Route::resource('pesan-masuk', PesanMasukController::class)->only(['index', 'show', 'destroy']);
        Route::post('pesan-masuk/{pesanMasuk}/status', [PesanMasukController::class, 'updateStatus'])->name('pesan-masuk.status');
        Route::post('pesan-masuk/{pesanMasuk}/balas', [PesanMasukController::class, 'reply'])->name('pesan-masuk.reply');
        Route::resource('permohonan-info', PermohonanInfoController::class)->only(['index', 'show', 'destroy']);
        Route::post('permohonan-info/{permohonanInfo}/status', [PermohonanInfoController::class, 'updateStatus'])->name('permohonan-info.status');
        Route::resource('pejabat', PejabatController::class);
        Route::resource('formulir', FormulirController::class);
    });

    Route::middleware('role:user,admin,super_admin')->group(function () {
        Route::resource('berita', BeritaController::class)->parameters(['berita' => 'berita']);
    });

    // Super admin only.
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('activity');
        Route::resource('manajemen-admin', ManajemenAdminController::class)->parameters(['manajemen-admin' => 'user']);
        Route::get('/pengaturan-website', [PengaturanController::class, 'index'])->name('settings');
        Route::put('/pengaturan-website', [PengaturanController::class, 'update'])->name('settings.update');
    });
});
