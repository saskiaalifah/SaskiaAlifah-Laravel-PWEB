<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MahasiswaController;

Route::resource('mahasiswa', MahasiswaController::class);
Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductController::class, 'index']);