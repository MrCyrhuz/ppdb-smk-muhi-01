<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\AsesmenController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PendaftarController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\BkkController;
use App\Http\Controllers\Admin\HasilController;

/*
|--------------------------------------------------------------------------
| Situs sekolah (publik)
|--------------------------------------------------------------------------
*/
Route::get('/', [SekolahController::class, 'beranda'])->name('home');
Route::get('/sejarah', [SekolahController::class, 'sejarah'])->name('sejarah');
Route::get('/guru', [SekolahController::class, 'guru'])->name('guru');
Route::get('/artikel', [SekolahController::class, 'artikel'])->name('artikel.index');
Route::get('/artikel/{slug}', [SekolahController::class, 'artikelDetail'])->name('artikel.detail');
Route::get('/bkk', [SekolahController::class, 'bkk'])->name('bkk');
Route::get('/bkk/{slug}', [SekolahController::class, 'bkkDetail'])->name('bkk.detail');
Route::get('/informasi', [SekolahController::class, 'informasi'])->name('informasi');

/*
|--------------------------------------------------------------------------
| PPDB (penerimaan peserta didik baru)
|--------------------------------------------------------------------------
*/
Route::get('/ppdb', [SekolahController::class, 'ppdb'])->name('ppdb');
Route::get('/ppdb/program-keahlian', [HomeController::class, 'program'])->name('program');
Route::get('/ppdb/alur-pendaftaran', [HomeController::class, 'alur'])->name('alur');
Route::get('/ppdb/bantuan', [HomeController::class, 'bantuan'])->name('bantuan');
Route::get('/ppdb/pengumuman', [HomeController::class, 'pengumuman'])->name('pengumuman');
Route::get('/pengumuman', [SekolahController::class, 'pengumuman'])->name('sekolah.pengumuman');
Route::get('/pengumuman/{slug}', [SekolahController::class, 'pengumumanDetail'])->name('pengumuman.detail');

/*
|--------------------------------------------------------------------------
| Pendaftaran
|--------------------------------------------------------------------------
*/
Route::get('/daftar', [DaftarController::class, 'create'])->name('daftar');
Route::post('/daftar', [DaftarController::class, 'store'])->name('daftar.store');
Route::get('/daftar/sukses/{nomor}', [DaftarController::class, 'sukses'])->name('daftar.sukses');

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Peserta (perlu login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PesertaController::class, 'dashboard'])->name('dashboard');
    Route::get('/hasil-seleksi', [PesertaController::class, 'hasilSeleksi'])->name('peserta.hasil');

    Route::get('/asesmen/cbt', [AsesmenController::class, 'cbt'])->name('asesmen.cbt');
    Route::get('/asesmen/pengetahuan-umum', [AsesmenController::class, 'umum'])->name('asesmen.umum');
    Route::get('/asesmen/minat-bakat', [AsesmenController::class, 'minat'])->name('asesmen.minat');
    Route::get('/asesmen/hasil', [AsesmenController::class, 'hasil'])->name('asesmen.hasil');
    Route::post('/asesmen/{kode}/simpan', [AsesmenController::class, 'simpan'])->name('asesmen.simpan');
    Route::post('/asesmen/{kode}/selesai', [AsesmenController::class, 'selesai'])->name('asesmen.selesai');
});

/*
|--------------------------------------------------------------------------
| Admin / panitia
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('pendaftar', PendaftarController::class)->only(['index', 'show', 'destroy']);
    Route::post('pendaftar/{pendaftar}/verifikasi', [PendaftarController::class, 'verifikasi'])
        ->name('pendaftar.verifikasi');
    Route::resource('artikel', ArtikelController::class)->except(['show'])
        ->parameters(['artikel' => 'artikel']);
    Route::get('verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi');
    Route::post('verifikasi/{pendaftar}', [VerifikasiController::class, 'update'])->name('verifikasi.update');
    Route::resource('pengumuman', PengumumanController::class)->except(['show'])
        ->parameters(['pengumuman' => 'pengumuman']);
    Route::resource('bkk', BkkController::class)->except(['show'])
        ->parameters(['bkk' => 'bkk']);
    Route::post('bkk/{bkk}/sematkan', [BkkController::class, 'pin'])->name('bkk.pin');
    // Pengumuman hasil seleksi
    Route::get('hasil', [HasilController::class, 'index'])->name('hasil.index');
    Route::post('hasil/umumkan-semua', [HasilController::class, 'umumkanSemua'])->name('hasil.umumkan-semua');
    Route::post('hasil/tarik-semua', [HasilController::class, 'tarikSemua'])->name('hasil.tarik-semua');
    Route::get('hasil/{pendaftar}/putuskan', [HasilController::class, 'edit'])->name('hasil.edit');
    Route::put('hasil/{pendaftar}', [HasilController::class, 'update'])->name('hasil.update');

    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('laporan/ekspor', [LaporanController::class, 'ekspor'])->name('laporan.ekspor');
});
