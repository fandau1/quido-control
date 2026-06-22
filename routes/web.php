<?php

use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Gateway\QuidoController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth', IsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function() { return redirect()->route('admin.devices.index'); })->name('index');
    Route::resource('devices', DeviceController::class);
    Route::resource('users', UserController::class);
});

Route::get('/login', function() {
    return view('auth.login');
})->name('login');

Route::post('/login', function() {
    $credentials = request()->only('username', 'password');
    if (Auth::attempt($credentials)) {
        request()->session()->regenerate();
        return redirect()->route('admin.index');
    }
    return back()->withErrors(['username' => 'Invalid credentials']);
});

Route::post('/logout', function() {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

/*
 * Quido devices api middleware
 */

Route::get('/device/{device:namespace}/fresh.xml', [QuidoController::class, 'fresh']);
Route::get('/device/{device:namespace}/is.xml', [QuidoController::class, 'heartbeat']);
Route::get('/device/{device:namespace}/set.xml', [QuidoController::class, 'set']);
