<?php

use App\Http\Controllers\PenggunaController;
use App\Models\KontenKuliner;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\InteraksiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KontenKulinerController;
use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;

// BERANDA
Route::get('/', [HomeController::class, 'index'])->name('home');

// DASHBOARD
Route::redirect('/dashboard', '/')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// FITUR PENGGUNA
Route::middleware('auth')->group(function () {

    // KONTEN KULINER
    Route::resource('konten', KontenKulinerController::class);

    // KATEGORI KULINER
    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    Route::get('/kategori/{kategori}', [KategoriController::class, 'show'])
        ->name('kategori.show');

    // PROFIL
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // LIKE DAN KOMENTAR
    Route::post('/konten/{id}/like', [InteraksiController::class, 'like'])
        ->name('konten.like');

    Route::post('/konten/{id}/komentar', [InteraksiController::class, 'komentar'])
        ->name('konten.komentar');

    Route::delete('/komentar/{id}', [InteraksiController::class, 'hapusKomentar'])
        ->name('komentar.hapus');

    // PESAN / DIRECT MESSAGE
    Route::get('/pesan', [PesanController::class, 'index'])
        ->name('pesan.index');

    Route::get('/pesan/{id}', [PesanController::class, 'show'])
        ->name('pesan.show');

    Route::post('/pesan/{id}', [PesanController::class, 'store'])
        ->name('pesan.store');

    // NOTIFIKASI
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');

    Route::post('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])
    ->name('notifikasi.baca');

    Route::get('/pengguna/{user}', [PenggunaController::class, 'show'])
    ->name('pengguna.show');
});

// AUTHENTICATION
require __DIR__.'/auth.php';
