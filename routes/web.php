
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::redirect('/', '/home');

Route::get('/home', function () {
    return view('home');
})->name('home');
// HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
})->name('home');

// HALAMAN DAN PROSES AUTHENTICATION
Route::middleware('guest')->group(function () {

    // Halaman Login
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    // Proses Login
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Halaman Register
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    // Proses Register
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
