<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/tes-layout', function () {
    return view('tes-layout');
});
