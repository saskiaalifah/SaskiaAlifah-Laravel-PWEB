<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LatihanController;
use App\Http\Controllers\ScheduleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductController::class, 'index']);
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('students', StudentController::class);
Route::resource('schedules', ScheduleController::class);

// Route Latihan
Route::get('/latihan/semua-mahasiswa', [LatihanController::class, 'semuaMahasiswa'])->name('latihan.semua');
Route::get('/latihan/jurusan-terbanyak', [LatihanController::class, 'jurusanTerbanyak'])->name('latihan.jurusan');
Route::get('/latihan/matkul-mahasiswa/{id}', [LatihanController::class, 'mataKuliahMahasiswa'])->name('latihan.matkul');
Route::get('/latihan/total-sks', [LatihanController::class, 'totalSks'])->name('latihan.sks');