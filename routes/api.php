<?php

use App\Http\Controllers\DocumentoControllerApi;
use App\Http\Controllers\TccControllerApi;
use App\Http\Controllers\UserControllerApi;
use App\Models\Tcc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

/* Rotas do Tcc */
/*
    MODIFICAR PARA UTILIZAR RESOURCES,
    PARA MANTER A INTEGRIDADE DOS JSONS RETORNADOS

    UserResources
    TccResources
    DocResources

*/
Route::get('/wordCloud', [TccControllerApi::class, 'dataWordCloud'])->name('wordCloud');
Route::get('/tcc',[TccControllerApi::class,'index'])->name('index');
Route::get('/tcc/{id}',[TccControllerApi::class,'show'])->name('show');
Route::get('/docs-do-tcc/{id}', [TccControllerApi::class,'tcc_docs'])->name('tcc_docs');
/* Rotas do Documento  */
Route::get('/documento', [DocumentoControllerApi::class,'index'])->name('index');
Route::get('/documeto/{id}', [DocumentoControllerApi::class, 'show'])->name('show');
/* Rotas dos users */
Route::get('/user', [UserControllerApi::class, 'findUser'])->name('find');