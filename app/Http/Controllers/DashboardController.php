<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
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

        $user = Auth::user();
        $today = now()->toDateString();
        //Pega todos os tccs do usuário, no caso se ele for orientador, verifica se a data é maior que a data do dia e organiza por dias da defesa
        if ($user->isAdmin()) {
            $tccs = Tcc::where('dia_defesa', '>', $today)->orderBy('dia_defesa')->get();

        } else {
            $tccs = $user->tccs()->where('tcc.dia_defesa', '>', $today)->orderBy('tcc.dia_defesa')->get();

        }
        return view('dashboard', ['tccs' => $tccs, 'dashboard' => new Dashboard()]);
    }


}
