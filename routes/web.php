<?php

use App\Http\Controllers\QuidoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/fresh.xml', [QuidoController::class, 'fresh']);
