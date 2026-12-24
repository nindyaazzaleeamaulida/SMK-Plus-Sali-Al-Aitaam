<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
| Rute bersama (branch main). Rute tiap modul ada di file terpisah:
| routes/modul1.php, routes/modul2.php, routes/modul3.php. File modul dimuat
| otomatis bila ada, jadi tiap branch modul cukup menambah file miliknya
| tanpa mengubah file ini. Ini mengurangi konflik saat penggabungan branch.
*/

Route::redirect('/', '/masuk');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'show'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->middleware('throttle:20,1');
});

Route::middleware(['auth', 'akun.aktif'])->group(function () {
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');

    Route::middleware('ganti.sandi')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        // Dashboard dasar per peran. Modul menggantinya dengan isi lengkap.
        Route::view('/admin', 'dashboard.admin')->middleware('peran:admin')->name('admin.dashboard');
        Route::view('/guru', 'dashboard.guru')->middleware('peran:guru')->name('guru.dashboard');
        Route::view('/siswa', 'dashboard.siswa')->middleware('peran:siswa')->name('siswa.dashboard');
    });
});

foreach (['modul1', 'modul2', 'modul3'] as $modul) {
    if (file_exists($berkas = __DIR__."/{$modul}.php")) {
        require $berkas;
    }
}
