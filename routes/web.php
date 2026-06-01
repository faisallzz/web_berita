<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontController;

// Rute umum non-authenticated
Route::get('/', [FrontController::class, 'beranda'])->name('beranda');
Route::get('/beranda', [FrontController::class, 'beranda'])->name('beranda');
Route::get('/tentang', [FrontController::class, 'tentang'])->name('tentang');
Route::get('/layanan', [FrontController::class, 'layanan'])->name('layanan');
Route::get('/kontak', [FrontController::class, 'kontak'])->name('kontak');
Route::get('/berita/{slug}', [FrontController::class, 'detailBerita'])->name('berita.detail');

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route Group Middleware Auth untuk bagian backend Admin
Route::middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::get('/admin/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/admin/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Resource routes untuk User, Article, dan Category
    Route::resource('admin/users', UserController::class);
    Route::resource('admin/articles', ArticleController::class);
    Route::resource('admin/categories', CategoryController::class);
    Route::resource('admin/tags', TagController::class);
});