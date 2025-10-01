<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\DownloadController;

Route::view('/layanan/penerbitan-surat-tanda-pendaftaran', 'layanan.penerbitan');
Route::view('/layanan/prosedur-pengangkatan-anak', 'layanan.pengangkatan');
Route::view('/layanan/penyaluran-logistik-bufferstock-bencana', 'layanan.bufferstock');

// profil
Route::view('/profil', 'profil.index')->name('profil.index');
// layanan
Route::view('/layanan', 'layanan.index')->name('layanan.index');
// berita
Route::view('/berita', 'berita.index')->name('berita.index');
// download
Route::view('/download', 'download.index')->name('download.index');
// PPID
Route::view('/ppid', 'ppid.index')->name('ppid.index');
// kontak
Route::view('/kontak', 'kontak.index')->name('kontak.index');

Route::get('/', function () {
    return view('beranda');  // resources/views/beranda.blade.php
})->name('beranda');

// pencarian
Route::get('/pencarian', [SearchController::class, 'index'])->name('pencarian.index');
// kontak/FAQ
Route::get('/faq/{kategori?}', [FaqController::class, 'index'])->name('faq.index');
// konten berita
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');
// konten layanan
Route::get('/layanan/{slug}', [LayananController::class, 'show'])->name('layanan.show');
// konten profil Sejarah Dinas Sosial
Route::get('/profil/{slug}', [ProfilController::class, 'show'])->name('profil.show');
// konten Download
Route::get('/download/{slug}', [DownloadController::class, 'show'])->name('download.show');
// Route baru untuk menangani proses download file
Route::get('/download/file/{filename}', [DownloadController::class, 'downloadFile'])->name('download.file');
