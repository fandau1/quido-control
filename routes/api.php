<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Gateway\QuidoController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/logout', [AuthController::class, 'logout']);

    /*
     * Devices
     */

    Route::prefix('device/{device:namespace}')
        ->group(function () {

            Route::get('/fresh.xml', [QuidoController::class, 'fresh']);

            Route::get('/is.xml', [QuidoController::class, 'heartbeat']);

            Route::get('/set.xml', [QuidoController::class, 'set']);
        });
});
