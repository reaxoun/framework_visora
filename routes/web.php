<?php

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
