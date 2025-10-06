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
        return view('admin.index', ['usuarios' => User::all()]);
    }
    public function create(Request $request)
    {
        Gate::authorize('is-admin');
        return app(\Laravel\Fortify\Http\Controllers\RegisteredUserController::class)->create($request);
    }
    public function store(Request $request)
    {
        Gate::authorize('is-admin');
        return app(\Laravel\Fortify\Http\Controllers\RegisteredUserController::class)->store($request, app(\App\Actions\Fortify\CreateNewUser::class));
    }

}
