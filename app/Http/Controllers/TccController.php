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

    public function index()
    {
        $user = Auth::user();

        if (is_null($user)) {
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Tcc $tcc)
    {
        Gate::authorize('see-tcc', $tcc);
        return view('tcc.show', ['tcc' => $tcc]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tcc $tcc)
    {
        Gate::authorize('see-tcc', $tcc);
        return view('tcc.update', ['tcc' => $tcc]);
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
