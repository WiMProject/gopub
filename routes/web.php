<?php

use App\Http\Controllers\PublicationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Static pages
Route::get('/about', function () {
    return view('pages.about');
})->name('about');
Route::get('/privacy', function () {
    return view('pages.privacy');
})->name('privacy');
Route::get('/terms', function () {
    return view('pages.terms');
})->name('terms');
Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

// Search routes (public)
Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');

// Public publication browsing (read-only)
Route::get('/explore', [PublicationController::class, 'explore'])->name('publications.explore');
Route::get('/publications/{publication}', [PublicationController::class, 'show'])
    ->whereNumber('publication')
    ->name('publications.show');

// Authentication routes
require __DIR__.'/auth.php';

// Protected routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Publication suggestions for autocomplete (authenticated)
    Route::get('/publications/suggestions', [PublicationController::class, 'suggestions'])->name('publications.suggestions');

    // Publication management routes (publisher & admin)
    Route::middleware('role:publisher,admin')->group(function () {
        Route::get('/publications', [PublicationController::class, 'index'])->name('publications.index');
        Route::get('/publications/create', [PublicationController::class, 'create'])->name('publications.create');
        Route::post('/publications', [PublicationController::class, 'store'])->name('publications.store');
        Route::get('/publications/{publication}/edit', [PublicationController::class, 'edit'])->name('publications.edit');
        Route::put('/publications/{publication}', [PublicationController::class, 'update'])->name('publications.update');
        Route::delete('/publications/{publication}', [PublicationController::class, 'destroy'])->name('publications.destroy');
        Route::get('/publications/{publication}/download', [PublicationController::class, 'download'])->name('publications.download');
    });

    // User management routes (admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/suggestions', [UserController::class, 'suggestions'])->name('users.suggestions');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});