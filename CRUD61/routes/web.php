<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;

// 1. Route untuk Halaman Statis (Home, About, Contact)
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// 2. Route untuk Fitur CRUD Posts
Route::resource('posts', PostController::class);

// 3. Route Latihan Sebelumnya (Tetap dipertahankan)
Route::get('/halo', function () {
    return 'Halo semua, selamat datang di aplikasi Laravel Aull!';
});

Route::get('/user/{id}', function ($id) {
    return 'User ID: ' . $id;
});

Route::get('/post/{slug}', function ($slug) {
    return "Post slug: $slug";
})->where('slug', '[a-z\-]+');