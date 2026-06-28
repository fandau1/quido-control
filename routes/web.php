<?php

use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('spa');
})->name('spa');


Route::middleware('auth:sanctum')->group(function () {
    /*
     * Admin - not SPA
     */
    Route::middleware(IsAdmin::class)
        ->prefix('admin')
        ->group(function () {

            Route::apiResource('devices', DeviceController::class);

            Route::apiResource('users', UserController::class);

            Route::get(
                '/devices/{device}/permissions',
                [DeviceController::class, 'permissions']
            );

            Route::post(
                '/devices/{device}/permissions',
                [DeviceController::class, 'permissionsUpdate']
            );
        });
});
