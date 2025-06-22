<?php

namespace App\Providers;

use App\Models\Aluno;
use App\Models\Orientador;
use App\Models\Tcc;
use App\Models\User;
use Auth;
use Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('see-tcc', function (User $user, Tcc $tcc) {
            switch ($user->tipo_usuario) {
                case 'admin':
                    return true;
                case 'aluno':
                    return $tcc->aluno()->is($user->getUser());
                case 'orientador':
                    return $tcc->orientador()->is($user->getUser());
                default:
                    return false;
            }

        });
        Gate::define('is-admin', function (User $user) {

            return $user->tipo_usuario == 'admin';
        });

    }
}
