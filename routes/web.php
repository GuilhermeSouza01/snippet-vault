<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\SnippetsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/snippets', [SnippetsController::class, 'index'])->name('snippets.index');
    Route::get('/snippets/create', [SnippetsController::class, 'create'])->name('snippets.create');
    Route::post('/snippets', [SnippetsController::class, 'store'])->name('snippets.store');
    Route::get('/snippets/{snippet}', [SnippetsController::class, 'show'])->name('snippets.show');
    Route::get('/snippets/{snippet}/edit', [SnippetsController::class, 'edit'])->name('snippets.edit');
    Route::put('/snippets/{snippet}', [SnippetsController::class, 'update'])->name('snippets.update');
    Route::delete('/snippets/{snippet}', [SnippetsController::class, 'destroy'])->name('snippets.destroy');
    Route::post('/snippets/{snippet}/favorite', [SnippetsController::class, 'toggleFavorite'])->name('snippets.favorite');
    Route::delete('/logout', [SessionController::class, 'destroy'])->name('logout');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});
