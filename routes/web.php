<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute tampilan (frontend saja)
|--------------------------------------------------------------------------
| Semua halaman masih statis. Data, form, dan aksi tombol nanti dihubungkan
| oleh backend (ganti Route::view dengan controller).
| $role   : 'employee' | 'admin'  (menentukan isi sidebar)
| $active : menu sidebar yang menyala
*/
Route::name('hadira.')->group(function () {
    Route::view('/', 'auth.login')->name('login');

    Route::prefix('karyawan')->name('employee.')->group(function () {
        Route::view('dashboard', 'karyawan.dashboard', ['role' => 'employee', 'active' => 'home'])->name('home');
        Route::view('riwayat', 'karyawan.riwayat', ['role' => 'employee', 'active' => 'history'])->name('history');
        Route::view('profil', 'karyawan.profil', ['role' => 'employee', 'active' => 'profile'])->name('profile');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::view('dashboard', 'karyawan.dashboard', ['role' => 'admin', 'active' => 'home'])->name('home');
        Route::view('karyawan', 'admin.karyawan', ['role' => 'admin', 'active' => 'employees'])->name('employees');
        Route::view('riwayat', 'karyawan.riwayat', ['role' => 'admin', 'active' => 'history'])->name('history');
        Route::view('profil', 'karyawan.profil', ['role' => 'admin', 'active' => 'profile'])->name('profile');
    });
});
