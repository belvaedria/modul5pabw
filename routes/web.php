<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NavigasiController;
use App\Http\Controllers\TrayekController;

use App\Http\Controllers\StudentController;
use App\Http\Controllers\MahasiswaController;

Route::get('/form', [MahasiswaController::class, 'form']);
Route::post('/simpan', [MahasiswaController::class, 'simpan']);
Route::get('/daftar-mahasiswa', [MahasiswaController::class, 'daftar']);

Route::get('/students', [StudentController::class, 'index'])->name('students.index');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Rute untuk menampilkan form pencarian navigasi
Route::get('/navigasi', [NavigasiController::class, 'index'])->name('navigasi.index');

// Rute untuk memproses input dari form dan menampilkan hasil
Route::post('/navigasi/cari', [NavigasiController::class, 'cari'])->name('navigasi.cari');

// Route untuk menampilkan halaman utama dengan sidebar pilihan trayek
Route::get('/trayek', [TrayekController::class, 'index'])->name('trayek.index');

// Route untuk menampilkan detail trayek yang dipilih berdasarkan ID-nya
Route::get('/trayek/{id_trayek}', [TrayekController::class, 'show'])->name('trayek.show');

// Route untuk menampilkan form edit
Route::get('/trayek/{id_trayek}/edit', [TrayekController::class, 'edit'])->name('trayek.edit');

// Route untuk memproses data dari form edit
Route::post('/trayek/{id_trayek}/update', [TrayekController::class, 'update'])->name('trayek.update');

// Route untuk menampilkan halaman konfirmasi hapus
Route::get('/trayek/{id_trayek}/hapus', [TrayekController::class, 'confirmDelete'])->name('trayek.confirmDelete');

// Route untuk "menjalankan" proses hapus
Route::post('/trayek/{id_trayek}/destroy', [TrayekController::class, 'destroy'])->name('trayek.destroy');