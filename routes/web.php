<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\AhpAdminController;
use App\Http\Controllers\AhpUserController;
use App\Http\Controllers\NilaiAlternatifController;
use App\Http\Controllers\PerhitunganController;
use App\Http\Controllers\RekomendasiObjektifController;
use App\Http\Controllers\RekomendasiSubjektifController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| rute Publik / Halaman Utama Petani (Frontend User)
|--------------------------------------------------------------------------
| Rute-rute ini dapat diakses secara publik tanpa perlu login.
| Digunakan oleh petani untuk melihat dashboard, filter hama padi, dan halaman informasi.
*/

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/reset-filter', [DashboardController::class, 'resetFilter'])
    ->name('reset-filter');

Route::get('/informasi', [DashboardController::class, 'informasi'])
    ->name('informasi');

Route::get('/tentang', [DashboardController::class, 'tentang'])
    ->name('tentang');

/*
|--------------------------------------------------------------------------
| Rute Kuesioner AHP Petani
|--------------------------------------------------------------------------
| Digunakan oleh petani untuk mengisi perbandingan kriteria berpasangan
| guna mendapatkan bobot kepentingan subjektif.
*/

Route::get('/ahp-user', [AhpUserController::class, 'index'])
    ->name('ahp.user');

Route::post('/ahp-user', [AhpUserController::class, 'hitung'])
    ->name('ahp.user.hitung');

/*
|--------------------------------------------------------------------------
| Rute Hasil Rekomendasi Subjektif (AHP-TOPSIS Petani)
|--------------------------------------------------------------------------
| Menghasilkan perangkingan pestisida yang dinormalisasi dengan bobot kriteria petani.
*/

Route::get('/rekomendasi-subjektif', [RekomendasiSubjektifController::class, 'index'])
    ->name('rekomendasi.subjektif');

Route::post('/rekomendasi-subjektif', [RekomendasiSubjektifController::class, 'proses'])
    ->name('rekomendasi.subjektif.proses');

Route::get('/rekomendasi-subjektif/hasil', [RekomendasiSubjektifController::class, 'hasil'])
    ->name('rekomendasi.subjektif.hasil');

/*
|--------------------------------------------------------------------------
| Rute Hasil Rekomendasi Objektif (AHP-TOPSIS Pakar/Admin)
|--------------------------------------------------------------------------
| Menghasilkan perangkingan pestisida yang dinormalisasi dengan bobot pakar yang tersimpan di DB.
*/

Route::get('/rekomendasi-objektif', [RekomendasiObjektifController::class, 'index'])
    ->name('rekomendasi.objektif');

/*
|--------------------------------------------------------------------------
| Rute Autentikasi (Auth) Admin
|--------------------------------------------------------------------------
| LoginController mengelola proses login panel administrator dengan proteksi middleware guest.
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.post');
});

// Logout hanya dapat diakses oleh user yang sudah masuk (auth)
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Rute Khusus Administrator (Panel Admin)
|--------------------------------------------------------------------------
| Semua rute di dalam grup ini wajib melalui autentikasi ('auth')
| dan pemeriksaan hak akses admin ('admin').
*/

Route::middleware(['auth', 'admin'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard Admin
    |--------------------------------------------------------------------------
    | Menampilkan statistik jumlah data yang tersimpan di database.
    */

    Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])
        ->name('dashboardadmin');

    /*
    |--------------------------------------------------------------------------
    | Manajemen Data Master (CRUD)
    |--------------------------------------------------------------------------
    | Menggunakan Resource Controller untuk kriteria, alternatif pestisida, dan user admin.
    */

    Route::resource('kriteria', KriteriaController::class);

    Route::resource('alternatif', AlternatifController::class);

    Route::resource('user', UserController::class);

    /*
    |--------------------------------------------------------------------------
    | Manajemen Pembobotan AHP Admin / Pakar
    |--------------------------------------------------------------------------
    | Mengelola form perbandingan berpasangan kriteria dari sudut pandang pakar
    | serta menampilkan hasil matriks konsistensi kriteria.
    */

    Route::get('/ahp-admin', [AhpAdminController::class, 'index'])
        ->name('ahp.admin');

    Route::post('/ahp-admin', [AhpAdminController::class, 'store'])
        ->name('ahp.admin.store');

    Route::get('/ahp-admin/hasil', [AhpAdminController::class, 'hasil'])
        ->name('ahp.admin.hasil');

    /*
    |--------------------------------------------------------------------------
    | Input Nilai Alternatif (Matriks Keputusan)
    |--------------------------------------------------------------------------
    | Menentukan skor desimal performa setiap pestisida terhadap tiap kriteria.
    */

    Route::get('/nilai-alternatif', [NilaiAlternatifController::class, 'index'])
        ->name('nilai-alternatif.index');

    Route::post('/nilai-alternatif', [NilaiAlternatifController::class, 'store'])
        ->name('nilai-alternatif.store');

    /*
    |--------------------------------------------------------------------------
    | Ringkasan Perhitungan AHP
    |--------------------------------------------------------------------------
    | Menampilkan bobot prioritas kriteria pakar yang aktif saat ini.
    */

    Route::get('/perhitungan/ahp', [PerhitunganController::class, 'ahp'])
        ->name('perhitungan.ahp');

    /*
    |--------------------------------------------------------------------------
    | Ringkasan Perhitungan TOPSIS
    |--------------------------------------------------------------------------
    | Menampilkan matriks keputusan, matriks ternormalisasi R, dan matriks terbobot V.
    */

    Route::get('/perhitungan/topsis', [PerhitunganController::class, 'topsis'])
        ->name('perhitungan.topsis');

    /*
    |--------------------------------------------------------------------------
    | Hasil Analisis Objektif Admin
    |--------------------------------------------------------------------------
    | Menampilkan hasil perangkingan akhir berserta detail langkah perhitungan TOPSIS.
    */

    Route::get('/admin/rekomendasi-objektif', [RekomendasiObjektifController::class, 'admin'])
        ->name('rekomendasi.objektif.admin');

    /*
    |--------------------------------------------------------------------------
    | Laporan dan Ekspor Rekomendasi
    |--------------------------------------------------------------------------
    | Menampilkan tabel laporan dan mendukung ekspor data rekomendasi ke PDF.
    */

    Route::get('/laporan/rekomendasi', [LaporanController::class, 'rekomendasi'])
        ->name('laporan.rekomendasi');
});