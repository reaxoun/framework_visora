<?php

use App\Http\Controllers\AddonLayananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HasilPekerjaanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\PaketLayananController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PenerimaanPesananController;
use App\Http\Controllers\PengerjaanPesananController;
use App\Http\Controllers\PenugasanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home');
Route::get('/home', HomeController::class)->name('home');
Route::get('/katalog-layanan', [HomeController::class, 'catalog'])->middleware('auth')->name('katalog-layanan');
Route::get('/media/kategori/{kategoriLayanan}', [KategoriLayananController::class, 'photo'])->name('kategori-layanan.photo');

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', fn () => view('auth.register'))->name('register');
    Route::get('/daftar', fn () => redirect()->route('register'));
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', [DashboardController::class, 'redirect'])->middleware('auth')->name('dashboard');

// Akses unduh hasil pekerjaan (Admin, User pemilik pesanan, atau Eksekutor penanggung jawab)
Route::get('/hasil-pekerjaan/{hasilId}/download', [HasilPekerjaanController::class, 'download'])
    ->middleware('auth')
    ->name('hasil-pekerjaan.download');

// Role Admin: Master Data (M1, M2, M3) + T2 Penugasan & Monitoring
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    Route::resource('kategori-layanan', KategoriLayananController::class)->except(['show'])->parameters(['kategori-layanan' => 'kategoriLayanan']);
    Route::resource('paket-layanan', PaketLayananController::class)->except(['show'])->parameters(['paket-layanan' => 'paketLayanan']);
    Route::resource('addon-layanan', AddonLayananController::class)->except(['show'])->parameters(['addon-layanan' => 'addonLayanan']);

    // T2: Penugasan Pesanan & Monitoring
    Route::get('/penugasan', [PenugasanController::class, 'index'])->name('penugasan.index');
    Route::post('/penugasan', [PenugasanController::class, 'store'])->name('penugasan.store');
    Route::get('/penugasan/{penugasanId}', [PenugasanController::class, 'show'])->name('penugasan.show');
});

// Role Eksekutor: T3 Penerimaan + T4 Pengerjaan + T5 Pengunggahan Hasil Pekerjaan
Route::middleware(['auth', 'role:eksekutor'])->group(function () {
    Route::get('/dashboard/eksekutor', [DashboardController::class, 'eksekutor'])->name('dashboard.eksekutor');

    // T3: Penerimaan Pesanan
    Route::get('/penerimaan-pesanan', [PenerimaanPesananController::class, 'index'])->name('penerimaan-pesanan.index');
    Route::get('/penerimaan-pesanan/{penugasanId}', [PenerimaanPesananController::class, 'show'])->name('penerimaan-pesanan.show');
    Route::post('/penerimaan-pesanan/{penugasanId}', [PenerimaanPesananController::class, 'store'])->name('penerimaan-pesanan.store');

    // T4: Pengerjaan & Progres Pesanan
    Route::get('/pengerjaan-pesanan', [PengerjaanPesananController::class, 'index'])->name('pengerjaan-pesanan.index');
    Route::get('/pengerjaan-pesanan/{penugasanId}', [PengerjaanPesananController::class, 'show'])->name('pengerjaan-pesanan.show');
    Route::post('/pengerjaan-pesanan/{penugasanId}/mulai', [PengerjaanPesananController::class, 'start'])->name('pengerjaan-pesanan.start');
    Route::post('/pengerjaan-pesanan/{penugasanId}/progres', [PengerjaanPesananController::class, 'storeProgres'])->name('pengerjaan-pesanan.progres');

    // T5: Pengunggahan Hasil Pekerjaan
    Route::get('/hasil-pekerjaan', [HasilPekerjaanController::class, 'index'])->name('hasil-pekerjaan.index');
    Route::get('/hasil-pekerjaan/{pengerjaanId}', [HasilPekerjaanController::class, 'show'])->name('hasil-pekerjaan.show');
    Route::post('/hasil-pekerjaan/{pengerjaanId}', [HasilPekerjaanController::class, 'store'])->name('hasil-pekerjaan.store');
    Route::delete('/hasil-pekerjaan/{hasilId}', [HasilPekerjaanController::class, 'destroy'])->name('hasil-pekerjaan.destroy');
});

// Role User: Dashboard & T1 Pemesanan Paket Layanan
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard/user', [DashboardController::class, 'user'])->name('dashboard.user');
    Route::post('/pemesanan', [PemesananController::class, 'store'])->name('pemesanan.store');
});
