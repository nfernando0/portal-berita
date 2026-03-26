<?php

use App\Models\Category;
use App\Models\News;
use App\Models\Topic;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $news = News::with(['categories', 'user'])
        ->latest()
        ->where('is_breaking', false)
        ->filter(request(['search']))
        ->where('is_publish', true)
        ->paginate(5);

    $topics = Topic::get();
    $popularNews = News::orderBy('views', 'desc')->take(5)->get();
    return view('home', compact('news', 'topics', 'popularNews'));
})->name('home');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('Dashboard.home');
    })->name('dashboard');

    Route::get('/dashboard/category/datatable', [App\Http\Controllers\Dashboard\CategoryController::class, 'dataCategory'])->name('category.datatable');
    Route::resource('/dashboard/category', 'App\Http\Controllers\Dashboard\CategoryController', ['names' => 'dashboard-category']);
    Route::resource('/dashboard/news', 'App\Http\Controllers\Dashboard\NewsController', ['names' => 'dashboard-news']);
    Route::get('/dashboard/user', function () {
        return view('Dashboard.content.User.index');
    })->name('dashboard.user');
});

Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'index'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.store');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout.store');


Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'index'])->name('auth.register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.store');

Route::middleware(['auth'])->group(function () {
    Route::resource('news', 'App\Http\Controllers\NewsController', ['names' => 'news']);
    Route::post('/news/{id}/bookmark', [App\Http\Controllers\NewsController::class, 'toggleBookmark'])->name('news.bookmark');

    Route::resource('profile', 'App\Http\Controllers\Auth\ProfileController', ['names' => 'profile']);
    Route::get('/profile/bookmarks', [App\Http\Controllers\Auth\ProfileController::class, 'bookmarks'])->name('profile.bookmarks');

    Route::post('/news/{id}/comment', [App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');

    // Route Hapus Komentar
    Route::delete('/comments/{id}', [App\Http\Controllers\CommentController::class, 'destroy'])->name('comments.destroy');
});
