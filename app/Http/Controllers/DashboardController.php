<?php

namespace App\Http\Controllers;

use App\Models\Tcc;
use Auth;
use DateInterval;
use DateTime;
use DB;
use Gate;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        //
    }

    public function index(){
        /* Pengando o dia atual e o valor de cinco dias atrás para criar um intervalo  */
        $user = Auth::user();
        $hoje = now()->toDateString();
        $cincoDiasFuturo = now()->addDays(5)->toDateString();
        if(Gate::allows('is-admin')){
            /* Pegando os tccs onde estão a cinco dias se serem defendidos */
            $tccs = (Tcc::with(['aluno', 'orientador']))
                    ->whereBetween('dia_defesa', [$hoje, $cincoDiasFuturo])
                    ->get();
        }else{
            $tccs = $user->tccs()
                    ->with(['aluno','orientador'])
                    ->whereBetween('dia_defesa', [$hoje, $cincoDiasFuturo])
                    ->get();
        }

        return view('dashboard', ['tccs' => $tccs]);
    }
}
