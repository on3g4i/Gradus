<?php

namespace App\Http\Controllers;

use App\Models\Tcc;
use Auth;
use Illuminate\Http\Request;

class TccController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $currentUser = Auth::user()->getUserType();
        $tccs = $currentUser->tccs()->cursorPaginate();
    
        return view('tcc.tccs', ['tccs' => $tccs]);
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
    public function edit()
    {
        return view('tcc.update');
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
