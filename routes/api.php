<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Middleware\ForceJsonResponse;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — sécurisées pour Flutter / Mobile
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->middleware(ForceJsonResponse::class)->group(function () {

    // ── Public ────────────────────────────────────────────────────
    Route::prefix('auth')->name('api.auth.')->group(function () {
        Route::post('register', [AuthController::class, 'register'])->name('register')
             ->middleware('throttle:5,1');   // max 5 inscriptions par minute par IP

        Route::post('login', [AuthController::class, 'login'])->name('login')
             ->middleware('throttle:10,1');  // max 10 tentatives par minute par IP
    });

    // ── Authentifié ───────────────────────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {

        // Auth & devices
        Route::prefix('auth')->name('api.auth.')->group(function () {
            Route::get('me',[AuthController::class, 'me'])->name('me');
            Route::post('logout',[AuthController::class, 'logout'])->name('logout');
            Route::post('logout-all',[AuthController::class, 'logoutAll'])->name('logout.all');
            Route::post('refresh',[AuthController::class, 'refresh'])->name('refresh');
            Route::get('devices',[AuthController::class, 'devices'])->name('devices');
            Route::delete('devices/{tokenId}',[AuthController::class, 'revokeDevice'])->name('devices.revoke');
        });

        // Ressources protégées
        Route::get('users',[UserController::class, 'index'])->name('api.users.index');
        Route::get('users/{user}',[UserController::class, 'show'])->name('api.users.show');
        Route::put('users/{user}',[UserController::class, 'update'])->name('api.users.update');
        Route::patch('users/{user}',[UserController::class, 'update'])->name('api.users.update');

        // Admin uniquement
        Route::middleware('role:admin')->group(function () {
            Route::delete('users/{user}', [UserController::class, 'destroy'])->name('api.users.destroy');
        });
    });

});
