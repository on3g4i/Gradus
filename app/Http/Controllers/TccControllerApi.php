<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Http\Request;
use App\Models\Tcc;
use App\Models\User;
use Gate;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
class TccControllerApi extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $tccs = Tcc::all();
        return response()->json([
            "message"=>"Tccs pegos com sucesso",
            "response"=>$tccs,
            "errors"=>[]
        ], 200);

        // try {
        //     $user = Auth::user();
        //     if (Gate::allows('is-admin')) {
        //         //Ver todos os documentos, inclusive os deletados
        //         $tccs = Tcc::with(['aluno', 'orientador'])->withTrashed()->paginate(2);
        //     } else {
        //         $tccs = $user->tccs()->with(['aluno', 'orientador'])->paginate(2);
        //     }

        //     return response()->json([
        //         "message" => "Busca realizada com sucesso",
        //         "response" => $tccs->toJson(),
        //         "errors" => [],
        //     ], 200);
        // } catch (\Exception $e) {
        //     return response()->json([
        //         "message" => "Ocorreu um erro na busca",
        //         "response" => [],
        //         "errors" => [$e->getMessage()]
        //     ], 500);
        // }
    }

    /**
     * Show the form for creating a new resource.
     */

    // Deixando, pois talvez use
    public function create()
    {
        Gate::authorize('can-create');
        return view('tcc.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    //Deixando pois talvez use
    public function store(Request $request)
    {
        //Faço as verificações dos dados passados, que vai ser o documento de termo;

        $valid = $request->validate([
            'nome' => 'max:100|required',
            'descricao' => 'nullable|max:255',
            'matricula' => 'required|exists:users,matricula',
            'data' => [
                'nullable',
                Rule::date()->after(today()),
            ]


        ]);
        //Crio o tcc com os dados (Sem a necessidade de criar TODOS os documentos de uma vez)
        $aluno_id = User::where('matricula', $valid['matricula'])->first()->id;

        $tcc = Tcc::create(
            [
                'nome_projeto' => $valid['nome'],
                'descricao' => $valid['descricao'],
                'orientador_id' => Auth::user()->id,
                'aluno_id' => $aluno_id,
                'dia_defesa' => $valid['data']
            ]
        );


        //Redireciono para o menu de criação do termo
        return redirect()->route('documento.termo');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //Por mais que haja uma gate, to garantindo que vou mandar alguma coisa com o móvel
        try {
            $objectTcc = Tcc::find($id);
            //Ele pode ver o tcc se ele tiver relacionado à ele
            Gate::authorize('see-tcc', $objectTcc);
            return response()->json([
                'message' => "Tcc encontrado com sucesso",
                'response' => $objectTcc,
                'errors' => []
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => "Houve um erro na busca",
                'response' => [],
                'errors' => [$e->getMessage()]
            ],500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */

    // Acho que essa é desnecessária
    // public function edit(Tcc $tcc)
    // {
    //     //Ele só edita se o tcc for dele e se não for um aluno
    //     Gate::authorize('can-edit', $tcc);
    //     return view('tcc.update', ['tcc' => $tcc, 'nome' => $tcc->aluno->name]);
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tcc $tcc)
    {
        $valid = $request->validate([
            'nome' => 'max:100|nullable',
            'descricao' => 'nullable|max:255',
        ]);
        $tcc->update($valid);
        return view('tcc.show', ['tcc' => $tcc, 'nome' => $tcc->aluno->name]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tcc $tcc)
    {
        // Se ele pode editar
        Gate::authorize('can-edit', $tcc);
        //Os orientadores NÃO PODEM apagar o tcc do sistema diretamente
        if (Gate::allows('is-orientador')) {
            $tcc->delete();
            //O admin ss
        } elseif (Gate::allows('is-admin')) {
            $tcc->forceDelete();
        }
        return redirect()->route('tcc.index');

    }
}

