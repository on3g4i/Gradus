<?php

namespace App\Http\Controllers;

use App\Models\User;
use Gate;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('is-admin');
        return view('admin.index', ['usuarios'=> User::all()]);
    }
   
}
