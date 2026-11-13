<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/nosotros', 'nosotros')->name('nosotros');
Route::view('/prueba-layout', 'prueba-layout');
