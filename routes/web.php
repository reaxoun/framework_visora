<?php

use App\Http\Controllers\AddonLayananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PenerimaanPesananController;
use App\Http\Controllers\PemesananController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/home', fn () => redirect()->route('home'));

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', fn () => view('auth.register'))->name('register');
    Route::get('/daftar', fn () => redirect()->route('register'));
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', [DashboardController::class, 'redirect'])->middleware('auth')->name('dashboard');
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    Route::resource('addon-layanan', AddonLayananController::class)->parameters(['addon-layanan' => 'addonLayanan']);
});

Route::middleware(['auth', 'role:eksekutor'])->group(function () {
    Route::get('/dashboard/eksekutor', [DashboardController::class, 'eksekutor'])->name('dashboard.eksekutor');
    Route::get('/penerimaan-pesanan', [PenerimaanPesananController::class, 'index'])->name('penerimaan-pesanan.index');
    Route::get('/penerimaan-pesanan/{penugasanId}', [PenerimaanPesananController::class, 'show'])->name('penerimaan-pesanan.show');
    Route::post('/penerimaan-pesanan/{penugasanId}', [PenerimaanPesananController::class, 'store'])->name('penerimaan-pesanan.store');
});

Route::middleware(['auth', 'role:user'])->get('/dashboard/user', [DashboardController::class, 'user'])->name('dashboard.user');
Route::middleware(['auth', 'role:user'])->post('/pemesanan', [PemesananController::class, 'store'])->name('pemesanan.store');
