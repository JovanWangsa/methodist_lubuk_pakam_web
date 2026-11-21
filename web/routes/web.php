<?php

use App\Http\Controllers\Admin\LupaPasswordController;
use App\Http\Controllers\HalamanPublikController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

// Sprint 1: Halaman 1 sampai 3.
Route::get('/', [HalamanPublikController::class, 'pembuka'])->name('pembuka');
Route::get('/beranda', [HalamanPublikController::class, 'beranda'])->name('beranda');
Route::get('/sejarah', [HalamanPublikController::class, 'sejarah'])->name('sejarah');

// Unit Pendidikan: halaman pengelompokan, lalu 4 halaman tiap unit (+ Alumni khusus SMA).
Route::get('/unit-pendidikan', [UnitController::class, 'index'])->name('unit.index');
Route::prefix('unit-pendidikan/{unit}')->name('unit.')->controller(UnitController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('profil', 'profil')->name('profil');
    Route::get('informasi', 'informasi')->name('informasi');
    Route::get('ppdb', 'ppdb')->name('ppdb');
    Route::get('alumni', 'alumni')->name('alumni');
    Route::post('alumni', 'simpanAlumni')->middleware('throttle:10,1')->name('alumni.simpan');
});

// PPDB online tiga langkah. Langkah 1 juga bisa diisi dari halaman PPDB khusus unit.
Route::prefix('daftar')->name('ppdb.')->controller(PendaftaranController::class)->group(function () {
    Route::get('/', 'langkah1')->name('daftar');
    Route::post('langkah-1', 'simpanLangkah1')->middleware('throttle:20,1')->name('langkah1.simpan');
    Route::get('langkah-2', 'langkah2')->name('langkah2');
    Route::post('langkah-2', 'simpanLangkah2')->middleware('throttle:20,1')->name('langkah2.simpan');
    Route::get('langkah-3', 'langkah3')->name('langkah3');
    Route::post('langkah-3', 'kirim')->middleware('throttle:10,1')->name('kirim');
    Route::get('selesai', 'selesai')->name('selesai');
});

// Peta situs untuk mesin pencari (robots.txt menunjuk ke sini).
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Halaman 26: kotak login E-Learning. Formulir dikirim langsung ke LMS sekolah (alamat di Pengaturan).
Route::get('/e-learning', [HalamanPublikController::class, 'elearning'])->name('elearning');

// Panel admin (Sprint 2). Tautan di email lupa password harus bernama password.reset.
Route::prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));
Route::get('/admin/reset-password/{token}', [LupaPasswordController::class, 'formReset'])
    ->middleware('guest')->name('password.reset');
