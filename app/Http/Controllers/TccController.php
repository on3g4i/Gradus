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

        if (is_null($user->tipo_usuario)) {
            abort(403);
        } else {
            $tccs = $user->getUser()->tccs()->cursorPaginate(2);
            if (Gate::allows('is-admin')) {
                $tccs = Tcc::all()->cursorPaginate(5);
            }
            return view('tcc.tccs', ['tccs' => $tccs]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tcc.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = $request->validate([
            'nome' => 'max:100|required',
            'descricao' => 'nullable|max:255'
        ]);
        $tcc = Tcc::create(
            [
                'nome_projeto' => $request['nome'],
                'descricao' => $request['descricao'],
                'aluno_id' => Auth::user()->getUser()->id
            ]
        );
        return redirect('tcc.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tcc $tcc)
    {
        //Se ele for admin, ele pode ver o tcc tmb
        Gate::authorize('see-tcc', $tcc);
        return view('tcc.show', ['tcc' => $tcc, 'nome' => $tcc->aluno()->getUser()->name]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tcc $tcc)
    {

        Gate::authorize('see-tcc', $tcc);
        return view('tcc.update', ['tcc' => $tcc, 'nome' => $tcc->aluno()->getUser()->name]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tcc $tcc)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tcc $tcc)
    {
        //Acho que somente admins poderão 'apagar' o tcc
        //Na verdade, usuários como professores podem se recusar a mestrar em um tcc
    }
}
