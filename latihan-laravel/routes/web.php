<?php

use App\Http\Controllers\MahasiswaWebController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaDetailController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\MahasiswaIpKController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return redirect()->route('web.matakuliah.index');
});

Route::get('/matakuliah', [MatakuliahController::class, 'index'])
    ->name('web.matakuliah.index');

Route::get('/matakuliah/{kode}', [MatakuliahController::class, 'show'])
    ->name('web.matakuliah.show');

Route::get('/mahasiswa/detail/{mahasiswa}', [MahasiswaDetailController::class, 'show'])
    ->whereNumber('mahasiswa')
    ->name('web.mahasiswa.show');

Route::get('/mahasiswa-ipk-tertinggi', [MahasiswaIpKController::class, 'index'])
    ->name('web.mahasiswa.ipk-tertinggi');

Route::get('/salam', function () {
    return 'Selamat datang di Pemrograman Web II';
});

Route::get('/mahasiswa/{nim}', function ($nim) {
    return 'NIM Mahasiswa: ' . $nim;
});

Route::get('/uji-matakuliah/{kode?}', function ($kode = null) {
    return 'Kode Mata Kuliah: ' . ($kode ?? 'Tidak ada kode');
});

Route::get('/semester/{angka}', function ($angka) {
    return 'Semester: ' . $angka;
})->whereNumber('angka');

Route::get('/data-mahasiswa', [MahasiswaController::class, 'index'])
    ->name('web.mahasiswa.index');

Route::get('/data-mahasiswa/{nim}', [MahasiswaController::class, 'show'])
    ->name('web.mahasiswa.detail');

Route::get('/cari-mahasiswa', [MahasiswaController::class, 'cari']);

Route::get('/mahasiswa-data', [MahasiswaWebController::class, 'index'])
    ->name('mahasiswa.data');