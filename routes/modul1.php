<?php

use App\Http\Controllers\Modul1 as M1;
use Illuminate\Support\Facades\Route;

/*
| Rute Modul 1: Manajemen Sistem dan Data Sekolah.
*/

// Lupa kata sandi lewat email pemulihan (sebelum login)
Route::middleware('guest')->prefix('lupa-sandi')->name('sandi.')->controller(M1\LupaSandiController::class)->group(function () {
    Route::get('/', 'formIdentitas')->name('lupa');
    Route::post('/', 'kirimKode')->middleware('throttle:5,1');
    Route::get('/verifikasi', 'formKode')->name('kode');
    Route::post('/verifikasi', 'periksaKode')->middleware('throttle:10,1');
    Route::get('/sandi-baru', 'formSandiBaru')->name('baru');
    Route::post('/sandi-baru', 'simpanSandiBaru');
});

Route::middleware(['auth', 'akun.aktif'])->group(function () {
    // Ganti kata sandi awal/sementara (tidak melewati middleware ganti.sandi)
    Route::get('/ganti-sandi-awal', [M1\GantiSandiAwalController::class, 'show'])->name('sandi.awal');
    Route::post('/ganti-sandi-awal', [M1\GantiSandiAwalController::class, 'update'])->name('sandi.awal.update');

    Route::middleware('ganti.sandi')->group(function () {
        // Profil semua peran
        Route::controller(M1\ProfilController::class)->prefix('profil')->name('profil.')->group(function () {
            Route::get('/', 'show')->name('show');
            Route::put('/sandi', 'ubahSandi')->name('sandi');
            Route::post('/email', 'kirimKodeEmail')->middleware('throttle:5,1')->name('email');
            Route::post('/email/verifikasi', 'verifikasiEmail')->middleware('throttle:10,1')->name('email.verifikasi');
        });

        // Pengumuman untuk guru dan siswa
        Route::middleware('peran:guru,siswa')->controller(M1\PengumumanPenggunaController::class)->group(function () {
            Route::get('/pengumuman', 'index')->name('pengumuman.index');
            Route::get('/pengumuman/{pengumuman}', 'show')->name('pengumuman.show');
        });

        // Panel admin
        Route::middleware('peran:admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/', M1\DashboardAdminController::class)->name('dashboard');

            Route::controller(M1\AkunController::class)->prefix('akun')->name('akun.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/tambah', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{akun}/ubah', 'edit')->name('edit');
                Route::put('/{akun}', 'update')->name('update');
                Route::patch('/{akun}/status', 'ubahStatus')->name('status');
                Route::post('/{akun}/reset-sandi', 'resetSandi')->name('reset');
            });
            Route::controller(M1\ImporAkunController::class)->prefix('akun-impor')->name('akun.impor.')->group(function () {
                Route::get('/', 'create')->name('create');
                Route::get('/templat', 'templat')->name('templat');
                Route::post('/', 'store')->name('store');
            });
            Route::controller(M1\KartuAkunController::class)->prefix('kartu-akun')->name('akun.kartu.')->group(function () {
                Route::get('/', 'create')->name('create');
                Route::post('/', 'cetak')->name('cetak');
                Route::get('/terakhir', 'terakhir')->name('terakhir');
            });

            Route::controller(M1\TahunAjaranController::class)->prefix('tahun-ajaran')->name('tahun-ajaran.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::put('/{tahunAjaran}', 'update')->name('update');
                Route::patch('/{tahunAjaran}/aktifkan', 'aktifkan')->name('aktifkan');
                Route::patch('/semester/{semester}/aktifkan', 'aktifkanSemester')->name('semester.aktifkan');
            });

            Route::controller(M1\DataMasterController::class)->prefix('data-master')->name('master.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/{jenis}', 'store')->whereIn('jenis', ['jurusan', 'kelas', 'mapel'])->name('store');
                Route::put('/{jenis}/{id}', 'update')->whereIn('jenis', ['jurusan', 'kelas', 'mapel'])->name('update');
                Route::patch('/{jenis}/{id}/status', 'ubahStatus')->whereIn('jenis', ['jurusan', 'kelas', 'mapel'])->name('status');
            });

            Route::controller(M1\PenempatanSiswaController::class)->prefix('penempatan-siswa')->name('penempatan.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::get('/kenaikan-kelas', 'formKenaikan')->name('kenaikan');
                Route::post('/kenaikan-kelas', 'prosesKenaikan')->name('kenaikan.proses');
            });

            Route::controller(M1\PenugasanGuruController::class)->prefix('penugasan-guru')->name('penugasan.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::patch('/{penugasan}/status', 'ubahStatus')->name('status');
            });

            Route::controller(M1\WaliKelasController::class)->prefix('wali-kelas')->name('wali-kelas.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
            });

            Route::resource('pengumuman', M1\PengumumanController::class)->except('show')->parameters(['pengumuman' => 'pengumuman']);
            Route::patch('pengumuman/{pengumuman}/publikasikan', [M1\PengumumanController::class, 'publikasikan'])->name('pengumuman.publikasikan');

            Route::resource('gamifikasi', M1\GamifikasiController::class)->except(['show', 'destroy'])->parameters(['gamifikasi' => 'konfigurasi']);
            Route::patch('gamifikasi/{konfigurasi}/status', [M1\GamifikasiController::class, 'ubahStatus'])->name('gamifikasi.status');

            Route::controller(M1\LencanaController::class)->prefix('lencana')->name('lencana.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::put('/{lencana}', 'update')->name('update');
            });
        });
    });
});
