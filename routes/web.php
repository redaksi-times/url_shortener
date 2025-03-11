<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShortUrlController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');

Route::get('/dashboard', function () {
    return redirect()->route('short_urls.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/shorten', [ShortUrlController::class, 'store'])->name('short_urls.store');
    Route::get('/s/{code}', [ShortUrlController::class, 'redirect'])->name('short_urls.redirect');
    Route::get('/short-urls', [ShortUrlController::class, 'index'])->name('short_urls.index');
});



require __DIR__ . '/auth.php';
