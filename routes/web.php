<?php
use App\Http\Controllers\KarierController as K;
use Illuminate\Support\Facades\Route;

Route::get('/', [K::class, 'dashboard'])->name('dashboard');
Route::get('/cari', [K::class, 'cari'])->name('cari');
Route::get('/perawat', [K::class, 'index'])->name('perawat.index');
Route::controller(App\Http\Controllers\LaporanController::class)->group(function () {
    Route::get('/str-sip', 'strsip')->name('strsip');
    Route::get('/proyeksi', 'proyeksi')->name('proyeksi');
    Route::get('/kriteria', 'kriteria')->name('kriteria');
    Route::put('/kriteria', 'simpanKriteria')->name('kriteria.simpan');
    Route::get('/laporan', 'laporan')->name('laporan');
    Route::get('/ekspor/{jenis}', 'ekspor')->name('ekspor');
});
Route::get('/perawat/tambah', [K::class, 'form'])->name('perawat.create');
Route::post('/perawat', [K::class, 'simpan'])->name('perawat.store');
Route::get('/perawat/{perawat}/ubah', [K::class, 'form'])->name('perawat.edit');
Route::put('/perawat/{perawat}', [K::class, 'simpan'])->name('perawat.update');
Route::get('/perawat/{perawat}', [K::class, 'show'])->name('perawat.show');
Route::get('/pengajuan', [K::class, 'pengajuan'])->name('pengajuan');
Route::post('/pengajuan', [K::class, 'ajukan'])->name('pengajuan.store');
Route::patch('/pengajuan/{pengajuan}', [K::class, 'setujui'])->name('pengajuan.setujui');
