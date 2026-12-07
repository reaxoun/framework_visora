<?php

use App\Http\Controllers\AddonLayananController;
use App\Http\Controllers\PenerimaanPesananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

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
