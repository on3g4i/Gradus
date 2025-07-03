<?php

use App\Http\Controllers\DocController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\TccController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::resource('tcc',TccController::class)->withTrashed(['index']);
    
});
