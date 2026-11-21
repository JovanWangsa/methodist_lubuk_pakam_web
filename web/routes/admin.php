<?php

use App\Http\Controllers\Admin\AktivitasController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DasborController;
use App\Http\Controllers\Admin\DataController;
use App\Http\Controllers\Admin\InstagramController;
use App\Http\Controllers\Admin\KontenController;
use App\Http\Controllers\Admin\LupaPasswordController;
use App\Http\Controllers\Admin\PendaftarController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PeranController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Admin\UnitAdminController;
use Illuminate\Support\Facades\Route;

/*
| Dasbor di /admin. Dimuat dari routes/web.php dengan awalan nama "admin.".
| Middleware "peran" memastikan akun aktif; "izin" memeriksa izin peran (config/izin.php).
| Pembatasan baris per unit (guru, siswa) dilakukan di controller.
*/

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.kirim');
    Route::get('lupa-password', [LupaPasswordController::class, 'form'])->name('password.lupa');
    Route::post('lupa-password', [LupaPasswordController::class, 'kirim'])->middleware('throttle:5,1')->name('password.kirim');
    Route::post('reset-password', [LupaPasswordController::class, 'reset'])->name('password.simpan');
});

Route::middleware(['auth', 'peran'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DasborController::class)->middleware('izin:dasbor.lihat')->name('dasbor');
    Route::get('profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('profil', [ProfilController::class, 'update'])->name('profil.simpan');

    // Siswa
    Route::get('status-pendaftaran', [SiswaController::class, 'status'])->middleware('izin:ppdb.status_sendiri')->name('siswa.status');

    // Konten website
    Route::resource('slide', SlideController::class)->except('show')->middleware('izin:slide.kelola');
    Route::middleware('izin:pengaturan.kelola')->group(function () {
        Route::get('pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
        Route::put('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        Route::get('instagram', [InstagramController::class, 'edit'])->name('instagram.edit');
        Route::put('instagram', [InstagramController::class, 'update'])->middleware('throttle:10,1')->name('instagram.update');
        Route::post('instagram/sinkron', [InstagramController::class, 'sinkron'])->middleware('throttle:10,1')->name('instagram.sinkron');
        Route::delete('instagram', [InstagramController::class, 'destroy'])->name('instagram.destroy');
    });
    // Blok konten: blok umum butuh konten.kelola, blok halaman unit dicek per unit di controller.
    Route::middleware('izin:konten.kelola,unit.kelola,unit.kelola_sendiri')->group(function () {
        Route::get('konten/grup/{grup}', [KontenController::class, 'index'])->name('konten.index');
        Route::get('konten/{kunci}', [KontenController::class, 'edit'])->name('konten.edit');
        Route::put('konten/{kunci}', [KontenController::class, 'update'])->name('konten.update');
    });

    // Unit pendidikan
    Route::middleware('izin:unit.kelola,unit.kelola_sendiri')->group(function () {
        Route::get('unit', [UnitAdminController::class, 'index'])->name('unit.index');
        Route::get('unit/{unit}/identitas', [UnitAdminController::class, 'edit'])->name('unit.edit');
        Route::put('unit/{unit}/identitas', [UnitAdminController::class, 'update'])->name('unit.update');
    });

    // Modul data umum (guru, misi, fasilitas, agenda, jalur PPDB, pengumuman, alumni, dst.).
    // Izin tiap sumber ada di config/dasbor.php.
    Route::prefix('data/{sumber}')->name('data.')->controller(DataController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('tambah', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{id}/ubah', 'edit')->whereNumber('id')->name('edit');
        Route::put('{id}', 'update')->whereNumber('id')->name('update');
        Route::delete('{id}', 'destroy')->whereNumber('id')->name('destroy');
    });

    // PPDB
    Route::middleware('izin:ppdb.lihat')->prefix('ppdb')->name('ppdb.')->controller(PendaftarController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('ekspor', 'ekspor')->name('ekspor');
        Route::get('{pendaftar}', 'show')->name('show');
        Route::put('{pendaftar}/status', 'status')->middleware('izin:ppdb.verifikasi')->name('status');
        Route::get('{pendaftar}/dokumen/{dokumen}', 'dokumen')->name('dokumen');
    });

    // Sistem
    Route::middleware('izin:pengguna.kelola')->group(function () {
        Route::resource('pengguna', PenggunaController::class)->except('show')->parameters(['pengguna' => 'pengguna']);
        Route::get('peran', PeranController::class)->name('peran');
    });
    Route::get('aktivitas', AktivitasController::class)->middleware('izin:aktivitas.lihat')->name('aktivitas');
});
