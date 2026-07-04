<?php

use App\Http\Controllers\Api\NamespaceController;
use App\Http\Controllers\Auth\TokenAuthController;
use App\Http\Controllers\Gateway\QuidoController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [TokenAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', [TokenAuthController::class, 'me']);

    Route::get('/namespaces', [NamespaceController::class, 'index']);

    Route::post('/logout', [TokenAuthController::class, 'logout']);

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
