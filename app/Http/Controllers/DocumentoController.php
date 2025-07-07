<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Tcc;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DocumentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  
    /**
     * Store a newly created resource in storage.
     */
    public function index()
    {
      $documentos = Documento::with('tcc.aluno')->groupBy(['user.id'])->get();  
      return view('documents.documentos', ['doc'=>$documentos]);
    }
    public function createTermo(Request $request, Tcc $tcc)
    {
        //Crio o documento
        //Salvo ele no banco de dados
        //Crio o pdf usando a view que eu criei
        //Coloco ele no storage do laravel
        //Envio para o admin via email ?
        $valid = $request->validate();
        //Para dar o commit certo
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Documento $documento)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Documento $documento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Documento $documento)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Documento $documento)
    {
        //
    }
}
