<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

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

// Search routes
Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/search/suggestions', [SearchController::class, 'suggestions'])
    ->middleware('throttle:60,1')
    ->name('search.suggestions');

// Publication autocomplete is also used by authenticated publishers/admins.
Route::get('/publications/suggestions', [PublicationController::class, 'suggestions'])
    ->middleware('throttle:60,1')
    ->name('publications.suggestions');

// Published publications can be read by guests. Drafts are still protected
// inside the controller/policy.
Route::get('/publications/{publication}', [PublicationController::class, 'show'])
    ->whereNumber('publication')
    ->name('publications.show');

Route::get('/publications/{publication}/download', [PublicationController::class, 'download'])
    ->whereNumber('publication')
    ->name('publications.download');

// Authentication routes
require __DIR__.'/auth.php';

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Publication management
    Route::get('/publications', [PublicationController::class, 'index'])->name('publications.index');

    Route::middleware('role:publisher,admin')->group(function () {
        Route::get('/publications/create', [PublicationController::class, 'create'])->name('publications.create');
        Route::post('/publications', [PublicationController::class, 'store'])->name('publications.store');
    });

    Route::get('/publications/{publication}/edit', [PublicationController::class, 'edit'])
        ->whereNumber('publication')
        ->name('publications.edit');
    Route::put('/publications/{publication}', [PublicationController::class, 'update'])
        ->whereNumber('publication')
        ->name('publications.update');
    Route::delete('/publications/{publication}', [PublicationController::class, 'destroy'])
        ->whereNumber('publication')
        ->name('publications.destroy');
});

// User management routes (admin only)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users/suggestions', [UserController::class, 'suggestions'])->name('users.suggestions');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->whereNumber('user')->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->whereNumber('user')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->whereNumber('user')->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->whereNumber('user')->name('users.destroy');
});
