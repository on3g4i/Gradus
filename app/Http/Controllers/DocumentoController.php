<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Tcc;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use function PHPUnit\Framework\isNull;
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
    public function createTermo(Tcc $tcc)
    {
        Gate::authorize('can-edit', $tcc);
        return view('documents.termo', ['tcc' => $tcc, 'usuario' => Auth::user()]);
    }
    public function storeTermo(Request $request, Tcc $tcc)
    {
        // Verificar os dados de usuário no sistema
        //Adicionar ao vetor de erros, caso o nome do professor não seja o do sistema, ou caso o aluno não seja o aluno do tcc
        $user = Auth::user();
        $request = $request->validate([
            'nome_professor' => 'max:100',
            'nome_aluno' => 'max:100'
        ], );

        return $this->store('documents.termo', 'Termo de aceite do Orientador', ['usuario' => $user, 'tcc' => $tcc], $tcc);
    }


    public function store($view, $tipo, array $attributes, Tcc $tcc)
    {
        $pdf = Pdf::loadView($view, $attributes);
        $user = Auth::user();
        $documento = array(
            'tipo' => $tipo,
            'url' => 'C:/Teste/Ola',
            'tcc_id' => $tcc->id,
            'autor_id' => $user->id
        );
        $documento = Documento::create($documento);
        return $pdf->stream();
    }
    public function save(Documento $documento)
    {

    }

    /**
     * Display the specified resource.
     */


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
    public function selectTipo(Request $request): void
    {

    }
}
