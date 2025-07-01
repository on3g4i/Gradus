<?php

namespace App\Http\Controllers;

use App\Models\Tcc;
use App\Models\User;
use Auth;
use Gate;
use Illuminate\Http\Request;
use Validator;

class TccController extends Controller
{



    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $user = Auth::user();
        if (Gate::allows('is-admin')) {
            $tccs = Tcc::with(['aluno', 'orientador'])->paginate(3);
        } else {
            $tccs = $user->tccs()->with(['aluno', 'orientador'])->paginate(3);
        }
        return view('tcc.tccs', ['tccs' => $tccs]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Gate::denies('is-aluno')) {
            return view('tcc.create');
        } else {
            abort(404);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Faço as verificações dos dados passados, que vai ser o documento de termo;
        
        $valid = $request->validate([
            'nome' => 'max:100|required',
            'descricao' => 'nullable|max:255',
            'aluno'=> 'required|exists:users,matricula'

        ]);
        //Crio o tcc com os dados (Sem a necessidade de criar TODOS os documentos de uma vez)
        $tcc = Tcc::create(
            [
                'nome_projeto' => $valid['nome'],
                'descricao' => $valid['descricao'],
                'orientador_id' => Auth::user()->id,
                'aluno_id' => User::where('matricula', $valid['aluno'])->get('id')
            ]
        );
        //Redireciono para o 'index'
        return redirect('tcc.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tcc $tcc)
    {
        //Ele pode ver o tcc se ele tiver relacionado à ele
        Gate::authorize('see-tcc', $tcc);
        return view('tcc.show', ['tcc' => $tcc, 'nome' => $tcc->aluno->name]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tcc $tcc)
    {
        //Ele só edita se o tcc for dele e se não for um aluno
        Gate::authorize('can-edit', $tcc);
        return view('tcc.update', ['tcc' => $tcc, 'nome' => $tcc->aluno->name]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tcc $tcc)
    {
        //Pego o request e modifico o tcc de acordo com os dados passados
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tcc $tcc)
    {
        //Orientadores poderão 'apagar' o tcc, mas com softdeletes
        //Admins vão poder, realmente, apaga-los da base de dados
        

    }
}
