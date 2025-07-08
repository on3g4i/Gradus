<?php

use App\Http\Controllers\DocumentoControllerApi;
use App\Http\Controllers\TccControllerApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/* Rotas do Tcc */
Route::get('/tcc',[TccControllerApi::class,'index'])->name('index');
Route::get('/tcc/{id}',[TccControllerApi::class,'show'])->name('show');

/* Rotas do Documento  */
Route::get('/documento', [DocumentoControllerApi::class,'index'])->name('index');
Route::get('/documeto/{id}', [DocumentoControllerApi::class, 'show'])->name('show');