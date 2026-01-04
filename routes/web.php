<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/berita/{post:slug}', [App\Http\Controllers\PostController::class, 'show'])->name('posts.show');
Route::post('/berita/{post:slug}/comment', [App\Http\Controllers\PostController::class, 'storeComment'])->name('comments.store');
Route::get('/kategori/{category:slug}', [App\Http\Controllers\CategoryController::class, 'show'])->name('categories.show');

Route::get('/dashboard', function () {
    return view('dashboard', [
        'postsCount' => \App\Models\Post::count(),
        'categoriesCount' => \App\Models\Category::count(),
        'commentsCount' => \App\Models\Comment::count(),
        'recentPosts' => \App\Models\Post::latest()->take(5)->get(),
        'recentComments' => \App\Models\Comment::with('post')->latest()->take(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('posts', App\Http\Controllers\Admin\PostController::class);
        Route::resource('comments', App\Http\Controllers\Admin\CommentController::class)->only(['index', 'destroy']);
    });
});

require __DIR__ . '/auth.php';
