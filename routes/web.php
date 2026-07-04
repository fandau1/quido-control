<?php

use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TokenController;
use App\Http\Controllers\Auth\SessionAuthController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

Route::view('/{any?}', 'spa')
    ->where('any', '^(?!admin|api).*$')
    ->name('spa');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [SessionAuthController::class, 'showLogin'])
        ->name('admin.login');

    Route::post('/admin/login', [SessionAuthController::class, 'login'])
        ->name('admin.login.post');
});

Route::middleware(['auth', IsAdmin::class])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {

        Route::post('/logout', [SessionAuthController::class, 'logout'])
            ->name('logout');

        Route::resource('', DeviceController::class);

        Route::resource('devices', DeviceController::class);

        Route::resource('users', UserController::class);

        Route::delete('tokens/{token}', [TokenController::class, 'destroy'])
            ->name('tokens.destroy');

        Route::get('tokens', [TokenController::class, 'index'])
            ->name('tokens.index');

        Route::get(
            'devices/{device}/permissions',
            [DeviceController::class, 'permissions']
        )->name('devices.permissions');

        Route::post(
            'devices/{device}/permissions',
            [DeviceController::class, 'permissionsUpdate']
        )->name('devices.permissions.update');
    });


