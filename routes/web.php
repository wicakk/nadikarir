<?php
use App\Http\Controllers\{AkunController as U, AuthController as A, KarierController as K, LaporanController as L, MasterController as M, ProfilController as P};
use App\Http\Middleware\Izin;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [A::class, 'form'])->name('login');
    Route::post('/masuk', [A::class, 'masuk'])->name('masuk');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [A::class, 'keluar'])->name('keluar');
    Route::get('/', [K::class, 'dashboard'])->middleware(Izin::class.':dashboard')->name('dashboard');

    Route::middleware(Izin::class.':profil')->group(function () {
        Route::get('/profil-saya', [P::class, 'form'])->name('profil');
        Route::put('/profil-saya', [P::class, 'simpan'])->name('profil.simpan');
    });

    Route::middleware(Izin::class.':perawat')->group(function () {
        Route::get('/cari', [K::class, 'cari'])->name('cari');
        Route::get('/perawat', [K::class, 'index'])->name('perawat.index');
        Route::get('/perawat/tambah', [K::class, 'index'])->defaults('mode', 'tambah')->name('perawat.create');
        Route::post('/perawat', [K::class, 'simpan'])->name('perawat.store');
        Route::get('/perawat/{perawat}/ubah', [K::class, 'index'])->defaults('mode', 'ubah')->name('perawat.edit');
        Route::put('/perawat/{perawat}', [K::class, 'simpan'])->name('perawat.update');
        Route::get('/perawat/{perawat}', [K::class, 'show'])->name('perawat.show');
        Route::post('/perawat/{perawat}/verifikasi', [K::class, 'verifikasi'])->name('perawat.verifikasi');
    });
    Route::middleware(Izin::class.':pengajuan')->group(function () {
        Route::get('/pengajuan', [K::class, 'pengajuan'])->name('pengajuan');
        Route::post('/pengajuan', [K::class, 'ajukan'])->name('pengajuan.store');
        Route::patch('/pengajuan/{pengajuan}', [K::class, 'setujui'])->name('pengajuan.setujui');
    });
    Route::get('/str-sip', [L::class, 'strsip'])->middleware(Izin::class.':strsip')->name('strsip');
    Route::get('/proyeksi', [L::class, 'proyeksi'])->middleware(Izin::class.':proyeksi')->name('proyeksi');
    Route::middleware(Izin::class.':laporan')->group(function () {
        Route::get('/laporan', [L::class, 'laporan'])->name('laporan');
        Route::get('/ekspor/{jenis}', [L::class, 'ekspor'])->name('ekspor');
    });
    Route::middleware(Izin::class.':kriteria')->group(function () {
        Route::get('/kriteria', [L::class, 'kriteria'])->name('kriteria');
        Route::put('/kriteria', [L::class, 'simpanKriteria'])->name('kriteria.simpan');
    });
    Route::middleware(Izin::class.':master')->prefix('master/{slug}')->group(function () {
        Route::get('/', [M::class, 'index'])->name('master');
        Route::post('/', [M::class, 'simpan'])->name('master.simpan');
        Route::put('/{id}', [M::class, 'ubah'])->name('master.ubah');
        Route::delete('/{id}', [M::class, 'hapus'])->name('master.hapus');
    });
    Route::middleware(Izin::class.':impor')->group(function () {
        Route::get('/impor', [\App\Http\Controllers\ImporController::class, 'index'])->name('impor');
        Route::get('/impor/unduh', [\App\Http\Controllers\ImporController::class, 'unduh'])->name('impor.unduh');
        Route::post('/impor', [\App\Http\Controllers\ImporController::class, 'proses'])->name('impor.proses');
    });
    Route::middleware(Izin::class.':pengguna')->group(function () {
        Route::get('/pengguna', [U::class, 'index'])->name('pengguna');
        Route::get('/pengguna/tambah', [U::class, 'form'])->name('pengguna.create');
        Route::post('/pengguna', [U::class, 'simpan'])->name('pengguna.store');
        Route::get('/pengguna/{user}/ubah', [U::class, 'form'])->name('pengguna.edit');
        Route::put('/pengguna/{user}', [U::class, 'simpan'])->name('pengguna.update');
        Route::delete('/pengguna/{user}', [U::class, 'hapus'])->name('pengguna.hapus');
        Route::get('/akses', [U::class, 'akses'])->name('akses');
        Route::put('/akses', [U::class, 'simpanAkses'])->name('akses.simpan');
    });
});
