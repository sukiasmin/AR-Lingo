<?php

use App\Http\Controllers\ARController;
use App\Http\Controllers\AdminAkunController;
use App\Http\Controllers\AdminHomeController;
use App\Http\Controllers\AdminKontenController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KontenController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PetunjukController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

// Auth (shared guru & admin)
Route::get('/guru/login', [AuthController::class, 'showLogin'])->name('guru.login');
Route::post('/guru/login', [AuthController::class, 'login'])->name('guru.login.post');
Route::post('/guru/logout', [AuthController::class, 'logout'])->name('guru.logout');

// Guru
Route::middleware('auth.guru')->group(function () {
    Route::get('/guru/home', [HomeController::class, 'guru'])->name('guru.home');
    Route::get('/guru/konten', [KontenController::class, 'index'])->name('guru.konten');
    Route::get('/guru/konten/tambah', [KontenController::class, 'create'])->name('guru.konten.tambah');
    Route::post('/guru/konten', [KontenController::class, 'store'])->name('guru.konten.store');
    Route::get('/guru/konten/{id}/edit', [KontenController::class, 'edit'])->name('guru.konten.edit');
    Route::put('/guru/konten/{id}', [KontenController::class, 'update'])->name('guru.konten.update');
    Route::delete('/guru/konten/{id}', [KontenController::class, 'destroy'])->name('guru.konten.destroy');
    Route::get('/guru/petunjuk', [PetunjukController::class, 'index'])->name('guru.petunjuk');
});

// Admin
Route::middleware('auth.admin')->group(function () {
    Route::get('/admin/home', [AdminHomeController::class, 'index'])->name('admin.home');

    // Kelola Konten
    Route::get('/admin/konten', [AdminKontenController::class, 'index'])->name('admin.konten');
    Route::get('/admin/konten/{kelas_id}', [AdminKontenController::class, 'show'])->name('admin.konten.show');
    Route::get('/admin/konten/{kelas_id}/tambah', [AdminKontenController::class, 'create'])->name('admin.konten.tambah');
    Route::post('/admin/konten/{kelas_id}', [AdminKontenController::class, 'store'])->name('admin.konten.store');
    Route::get('/admin/konten/{kelas_id}/{vocab_id}/edit', [AdminKontenController::class, 'edit'])->name('admin.konten.edit');
    Route::put('/admin/konten/{kelas_id}/{vocab_id}', [AdminKontenController::class, 'update'])->name('admin.konten.update');
    Route::delete('/admin/konten/{kelas_id}/{vocab_id}', [AdminKontenController::class, 'destroy'])->name('admin.konten.destroy');

    // Kelola Akun
    Route::get('/admin/akun', [AdminAkunController::class, 'index'])->name('admin.akun');
    Route::get('/admin/akun/tambah', [AdminAkunController::class, 'create'])->name('admin.akun.tambah');
    Route::post('/admin/akun', [AdminAkunController::class, 'store'])->name('admin.akun.store');
    Route::get('/admin/akun/{id}/edit', [AdminAkunController::class, 'edit'])->name('admin.akun.edit');
    Route::put('/admin/akun/{id}', [AdminAkunController::class, 'update'])->name('admin.akun.update');
    Route::delete('/admin/akun/{id}', [AdminAkunController::class, 'destroy'])->name('admin.akun.destroy');
});

// Murid
Route::get('/murid/gabung', [KelasController::class, 'showJoin'])->name('murid.gabung');
Route::post('/murid/gabung', [KelasController::class, 'join'])->name('murid.gabung.post');
Route::post('/murid/keluar', [KelasController::class, 'keluar'])->name('murid.keluar');

Route::middleware('kelas.session')->group(function () {
    Route::get('/murid/home', [HomeController::class, 'murid'])->name('murid.home');
});

// AR
Route::get('/ar/{kode_kelas}', [ARController::class, 'show'])->name('ar.show');
Route::post('/ar/vocab/{id}/position', [ARController::class, 'savePosition'])->name('ar.vocab.position');
