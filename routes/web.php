<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicPageController; // <-- Tambahkan ini di atas

Route::get('/', function () {
    return view('welcome');
});

// Route untuk Halaman Dinamis (Profil, Visi, Misi, dll)
// Ini akan menangani URL seperti: btikp.test/tentang-kami
Route::get('/{slug}', [PublicPageController::class, 'show'])->name('public.page.show');
