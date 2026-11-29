<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PenjadwalanPenggunaController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware(['auth', 'aktif'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('kehadiran')->name('kehadiran.')->group(function (): void {
        Route::get('/', [KehadiranController::class, 'index'])->name('index');
        Route::get('/unduh', [KehadiranController::class, 'unduh'])->name('unduh');
        Route::post('/izin', [KehadiranController::class, 'ajukanIzin'])->name('izin');
        Route::post('/{penjadwalan}/masuk', [KehadiranController::class, 'masuk'])->name('masuk');
        Route::patch('/{kehadiran}/keluar', [KehadiranController::class, 'keluar'])->name('keluar');
    });

    Route::get('/jadwal-saya', [PenjadwalanPenggunaController::class, 'saya'])->name('penjadwalan.saya');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    Route::middleware('can:admin')->group(function (): void {
        Route::get('/karyawan/ekspor', [PenggunaController::class, 'ekspor'])->name('pengguna.ekspor');
        Route::resource('karyawan', PenggunaController::class)
            ->parameters(['karyawan' => 'pengguna'])
            ->names('pengguna');

        Route::resource('jadwal', JadwalController::class)->except('show');
        Route::resource('penjadwalan', PenjadwalanPenggunaController::class)->except('show');
    });
});
