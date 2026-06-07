<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Models\User;
use App\Models\Category;
use App\Models\Article;

// Rute umum non-autentikasi
Route::get('/', function () {
    return view('welcome');
});
Route::get('/beranda', function () {
    return view('user.beranda');
});
Route::get('/tentang', function () {
    return view('user.tentang');
});

// Autentikasi bawaan Laravel UI
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Rute Group untuk Admin (Hanya boleh diakses oleh user yang sudah Login)
Route::middleware(['auth'])->group(function () {

    // Halaman Utama Dashboard
   Route::get('/admin/dashboard', function () {

    $userCount = User::count();
    $categoryCount = Category::count();
    $articleCount = Article::count();

    return view('admin.dashboard', compact(
        'userCount',
        'categoryCount',
        'articleCount'
    ));
})->name('admin.dashboard');

    // CRUD Pengguna, Kategori & Berita
    Route::resource('/admin/users', UserController::class);
    Route::resource('/admin/categories', CategoryController::class);
    Route::resource('/admin/articles', ArticleController::class);

});
