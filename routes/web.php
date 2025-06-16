<?php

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
    Route::get('/tccs', [TccController::class, 'index'])->name('tcc.index');
    Route::get('/tcc/criar', [TccController::class, 'create'])->name('tcc.create');
    Route::post('/tcc/criar', [TccController::class, 'store'])->name('tcc.store');
    Route::get('/tcc/editar', [TccController::class, 'edit'])->name('tcc.edit');

});
