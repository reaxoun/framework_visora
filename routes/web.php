<?php

use App\Http\Controllers\AddonLayananController;
use App\Http\Controllers\PenerimaanPesananController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home');

Route::get('/home', function () {
    return view('home');
})->name('home');

Route::get('/tes-layout', function () {
    return view('tes-layout');
});

Route::get('/dashboard/admin', fn () => view('dashboard.admin', ['role' => 'admin']));
Route::get('/dashboard/user', fn () => view('dashboard.user', ['role' => 'user']));
Route::get('/dashboard/eksekutor', fn () => view('dashboard.eksekutor', ['role' => 'eksekutor']));

// M3: Master Data Add-on Layanan (Helga)
Route::resource('addon-layanan', AddonLayananController::class)->except(['show']);

// T3: Penerimaan Pesanan oleh Eksekutor (Helga)
Route::get('/penerimaan-pesanan', [PenerimaanPesananController::class, 'index'])
    ->name('penerimaan-pesanan.index');
Route::get('/penerimaan-pesanan/{penugasan}', [PenerimaanPesananController::class, 'show'])
    ->name('penerimaan-pesanan.show');
Route::post('/penerimaan-pesanan/{penugasan}', [PenerimaanPesananController::class, 'store'])
    ->name('penerimaan-pesanan.store');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
