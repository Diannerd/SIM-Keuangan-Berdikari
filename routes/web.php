<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\JenisPembayaranController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Settings\UserController;
use App\Http\Controllers\Settings\ActivityLogController;

/*
|─────────────────────────────────────────────────────────────
|  AUTH ROUTES (guest only — tidak bisa diakses jika sudah login)
|─────────────────────────────────────────────────────────────
*/
Route::middleware('guest')->group(function () {
    Route::get('/',       [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login.page');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Register (bisa diakses siapa saja dulu, nanti dikunci di halaman oleh admin)
Route::post('/register', [AuthController::class, 'register'])->name('register');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|─────────────────────────────────────────────────────────────
|  PROTECTED ROUTES — harus login dulu (auth)
|─────────────────────────────────────────────────────────────
*/
Route::middleware('auth')->group(function () {

    /*
    |── DASHBOARD ─────────────────────────────────────────
    |   Bisa diakses admin & petugas
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,petugas')
        ->name('dashboard');

    /*
    |── PROFIL SAYA (semua user yang login) ───────────────
    */
    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

    /*
    |── DATA SISWA ─────────────────────────────────────────
    |   Admin & petugas boleh lihat & input
    |   Hapus hanya admin
    */
    Route::middleware(['auth', 'role:admin,petugas'])->group(function () {

        // Sudah ada:
        Route::resource('siswa', SiswaController::class)->except(['destroy']);
        Route::resource('kelas', KelasController::class);

        Route::resource('jenis-pembayaran', JenisPembayaranController::class)
            ->parameters(['jenis-pembayaran' => 'jenisPembayaran']);

        Route::resource('tahun-ajaran', TahunAjaranController::class)
            ->parameters(['tahun-ajaran' => 'tahunAjaran']);

        Route::resource('metode-pembayaran', MetodePembayaranController::class)
            ->parameters(['metode-pembayaran' => 'metodePembayaran']);

        Route::resource('tagihan', TagihanController::class)->except(['destroy']);

        Route::get('/tagihan/generate/form', [TagihanController::class, 'formGenerate'])
            ->name('tagihan.generate');
        Route::post('/tagihan/generate-massal', [TagihanController::class, 'generateMassal'])
            ->name('tagihan.store-massal');

        Route::resource('pembayaran', PembayaranController::class)->except(['destroy']);

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        // Cetak kwitansi PDF
        Route::get('/pembayaran/{pembayaran}/kwitansi', [PembayaranController::class, 'kwitansi'])
            ->name('pembayaran.kwitansi');

        Route::get('/api/siswa/{siswa}/tagihan', [PembayaranController::class, 'tagihanSiswa'])
            ->name('pembayaran.tagihan-siswa');

        // Fitur khusus ADMIN (Hapus & Export)
        Route::middleware('role:admin')->group(function () {
            // Hapus resource (destroy) hanya untuk admin
            Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
            Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
            Route::delete('/tagihan/{tagihan}', [TagihanController::class, 'destroy'])->name('tagihan.destroy');

            // Export Laporan hanya untuk Admin
            Route::get('/laporan/cetak-pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.cetak-pdf');
            Route::get('/laporan/cetak-excel', [LaporanController::class, 'cetakExcel'])->name('laporan.cetak-excel');
        });
    });

    // Route verifikasi QR — bisa discan publik tanpa login
    Route::get('/verifikasi/{no_kwitansi}', [PembayaranController::class, 'verifikasi'])
        ->name('pembayaran.verifikasi')
        ->withoutMiddleware(['auth', 'role']);

    /*
    |── PENGATURAN — HANYA ADMIN ────────────────────────────
    */
    Route::prefix('settings')->middleware('role:admin')->group(function () {

        // Kelola pengguna
        Route::resource('users', UserController::class);

        // Activity log (audit trail)
        Route::get('activity-log', [ActivityLogController::class, 'index'])
            ->name('activity-log.index');
    });

});
