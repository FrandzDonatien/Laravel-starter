<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ── Auth ─────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('login',    [AuthController::class, 'login'])->name('login.submit');
    Route::get('register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Protégé ───────────────────────────────────────────────────────
Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/',          fn () => redirect()->route('dashboard'));
    Route::get('dashboard',  [DashboardController::class, 'index'])->name('dashboard');
});
