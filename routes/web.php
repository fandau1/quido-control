<?php

use App\Http\Controllers\QuidoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/fresh.xml', [QuidoController::class, 'fresh']);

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
