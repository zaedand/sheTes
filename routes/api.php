<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\ApiAuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->group(function () {
    Route::post('/login', [ApiAuthController::class, 'login'])
        ->middleware('throttle:api-login')
        ->name('login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', [ApiAuthController::class, 'user'])->name('user');
        Route::post('/logout', [ApiAuthController::class, 'logout'])->name('logout');

        Route::apiResource('users', UserController::class);
        Route::post('/users/{user}/restore', [UserController::class, 'restore'])->name('users.restore');
    });
});
