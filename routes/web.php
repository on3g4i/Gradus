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
    Route::resource('tcc', TccController::class);
    Route::controller(DocumentoController::class)->group(function () {
        Route::get('/documentos', 'index')->name('documentos.index');
        Route::get('/documentos/create/termo/{tcc}', 'createTermo')->name('documentos.createTermo');
        Route::post('/documentos/termo/{tcc}', 'storeTermo')->name('documentos.termo');
        Route::post('/documentos/tipo', 'selectTipo')->name('documentos.selecao_tipos');

    });
    Route::view('/documentos/tipo', 'documents.seleciona-tipo')->name('documentos.tipos');


});
