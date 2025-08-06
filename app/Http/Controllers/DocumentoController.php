<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Tcc;
use Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use Illuminate\Validation\Rule;

use Validator;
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
        $user = Auth::user();
        if (Gate::allows('is-admin')) {
            //Ver todos os documentos, inclusive os deletados
            $documentos = Tcc::with(['documentos'])->withTrashed()->paginate(2);
        } else {
            $documentos = $user->tccs()->with(['documentos'])->paginate(2);
        }
        return view('documents.documentos', ['documentos' => $documentos]);
    }

    /*  public function create(Request $request, Tcc $tcc)
     {
         Gate::authorize('can-edit', $tcc);
         $request = Validator::make(
             $request->all(),
             ['type' => ['required', Rule::in(['termo', 'banca', 'defesa'])]],
             [
                 'required' => 'Por favor, selecione um tipo de documento a ser criado',
                 'type.in' => 'O valor escolhido é inválido'
             ]
         )->validate();

         return view("documents." . $request['type'], ['tcc' => $tcc, 'usuario' => Auth::user()]);

     } */
    public function tipo(Tcc $tcc)
    {
        Gate::authorize('can-edit', $tcc);
        return view('documents.tipo', ['tcc' => $tcc]);
    }

    public function store(Request $request, Tcc $tcc)
    {
        $valid = Validator::make($request->all(), ['nome' => 'required'], ['required' => 'Defina o nome do documento'])->validate();
        $tcc = $tcc->id;
        $autor = Auth::user()->id;

        $documento = ['tipo' => 'Tipo qualquer', 'nome_arquivo' => $valid['nome'], 'url' => 'teste/som', 'tcc_id' => $tcc, 'autor_id' => $autor];
        Documento::create($documento);
        return to_route('documentos.index');
    }

    public function show(Documento $documento)
    {
        return '';
    }
    public function baixar(Documento $documento)
    {
        // Eu vou chamar o dado
        // Eu vou pegar o dado pela URL
        // A partir dessa url, eu recupero o documento
    }

    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    /*  public function edit(Documento $documento)
     {
         //
     } */

    /**
     * Update the specified resource in storage.
     *//* 
public function update(Request $request, Documento $documento)
{
//
} */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Documento $documento)
    {
        Gate::authorize('can-edit-document', $documento);
        //Deleta o documento com softDeletes
        $documento->delete();
        return to_route('documentos.index');
    }
}
