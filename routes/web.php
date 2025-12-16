<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PendidikanController;
use App\Http\Controllers\PpdbController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/profile', [ProfileController::class, 'index']);
Route::get('/pendidikan', [PendidikanController::class, 'index']);
Route::get('/kontak', function () {
    return view('kontak.index');
});
Route::get('/ppdb', [PpdbController::class, 'index']);
Route::get('/berita', function () {
    return view('berita.index');
});
Route::get('/artikel', function () {
    return view('artikel.index');
})->name('artikel');
Route::get('/berita/detail', function () {
    return view('berita.detail-berita');
})->name('detail-berita');
Route::get('/artikel/detail', function () {
    return view('artikel.detail-artikel');
})->name('detail-artikel');

Route::get('/pendidikan/prestasi', [PendidikanController::class, 'prestasi'])->name('pendidikan.prestasi');
