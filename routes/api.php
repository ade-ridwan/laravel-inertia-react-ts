<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

/*
|--------------------------------------------------------------------------
| API Version 1 Routes
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->name('api.v1.')->group(function () {
    // Public routes
    Route::prefix('auth')->name('auth.')->group(function () {
        // Route::post('login', [AuthController::class, 'login'])->name('login');
        // Route::post('register', [AuthController::class, 'register'])->name('register');
    });

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        // Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
        // Route::get('auth/me', [AuthController::class, 'me'])->name('auth.me');

        // Add your protected API routes here
        // Route::apiResource('users', UserController::class);
    });
});
