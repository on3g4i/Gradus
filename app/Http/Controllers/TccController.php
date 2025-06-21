<?php

namespace App\Http\Controllers;

use App\Models\Tcc;
use App\Models\User;
use Auth;
use Gate;
use Illuminate\Http\Request;

class TccController extends Controller
{
     

    /**
     * Display a listing of the resource.
     */
    
    private function getCurrentUser()
    {
        return Auth::user()->getUser();
    }
     public function index()
    {
        $tccs = $this->getCurrentUser()->tccs()->cursorPaginate(1);
    
        return view('tcc.tccs', ['tccs' => $tccs , 'tipo_usuario'=> $this->getCurrentUser()->getUser()]);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Tcc $tcc)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tcc $tcc)
    {
        Gate::authorize('edit-tcc', $tcc);   
        return view('tcc.update', ['tcc'=> $tcc]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tcc $tcc)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tcc $tcc)
    {
        //
    }
}
