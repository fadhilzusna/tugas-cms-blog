<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

/*
|--------------------------------------------------------------------------
| Web Routes - Halaman Publik Blog
|--------------------------------------------------------------------------
|
| Semua route di bawah ini adalah halaman publik yang dapat diakses
| pengunjung tanpa login. CMS admin (login, CRUD) tetap berjalan
| di PHP native terpisah.
|
*/

// Beranda - menampilkan 5 artikel terbaru
// Contoh: / atau /?kategori=2
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');

// Filter artikel berdasarkan kategori via URL segment
// Contoh: /kategori/3
Route::get('/kategori/{id}', [PublicController::class, 'filterKategori'])
    ->where('id', '[0-9]+')
    ->name('kategori.filter');

// Halaman detail artikel
// Contoh: /artikel/5
Route::get('/artikel/{id}', [PublicController::class, 'detail'])
    ->where('id', '[0-9]+')
    ->name('artikel.detail');
