<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;

/*
|--------------------------------------------------------------------------
| Web Routes - Simple & Conflict Free
|--------------------------------------------------------------------------
*/

// === HOME ROUTE ===
Route::get('/', [GameController::class, 'index'])->name('home');

// === AUTHENTICATION ROUTES ===
Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// === GAME ROUTES ===
// Public game list (alternatif dari home)
Route::get('/games', [GameController::class, 'index'])->name('games.index');

// Routes yang butuh authentication - SPECIFIC ROUTES FIRST
Route::middleware('auth')->group(function () {
    // Create routes (harus di atas {game} parameter routes)
    Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
    Route::post('/games/store', [GameController::class, 'store'])->name('games.store'); // Ganti dari /games ke /games/store

    // Edit & Update routes dengan parameter
    Route::get('/games/{game}/edit', [GameController::class, 'edit'])->name('games.edit');
    Route::put('/games/{game}/update', [GameController::class, 'update'])->name('games.update'); // Specific endpoint
    Route::delete('/games/{game}/destroy', [GameController::class, 'destroy'])->name('games.destroy'); // Specific endpoint
});

// Public game routes dengan parameter (di bawah specific routes)
Route::get('/games/{game}/play', [GameController::class, 'play'])->name('games.play');
Route::get('/games/{game}/download', [GameController::class, 'download'])->name('games.download');
