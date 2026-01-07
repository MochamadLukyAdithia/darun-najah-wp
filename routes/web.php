<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PendidikanController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\SosmedController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profile', [ProfileController::class, 'index'])->name('profil-pesantren');
Route::get('/pendidikan', [PendidikanController::class, 'index'])->name('pendidikan');
Route::get('/kontak', [SosmedController::class, 'index'])->name('kontak');
Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb');
Route::get('/berita', [NewsController::class, 'index'])->name('berita');
Route::get('/artikel', [ArticleController::class, 'index'])->name('artikel');
Route::get('/berita/detail/{id}', [NewsController::class, 'show'])->name('detail-berita');
   
Route::get('/artikel/detail/{id}',[ArticleController::class, 'show'])->name('detail-artikel');

Route::get('/pendidikan/prestasi', [PendidikanController::class, 'prestasi'])->name('pendidikan.prestasi');
