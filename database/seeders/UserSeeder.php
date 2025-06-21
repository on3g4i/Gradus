<?php

namespace Database\Seeders;

use App\Models\Aluno;
use App\Models\Orientador;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@escola.com'],
            [
                'name' => 'Admin Principal',
                'tipo_usuario' => 'admin',
                'password' => bcrypt('senha123')
            ]
        );
        User::factory()->count(10)->create()->each(
            function ($user) {
                switch ($user->tipo_usuario) {
                    case 'aluno':
                        $usuario = Aluno::factory()->create();
                        $user->aluno_id = $usuario->id;
                        break;
                    case 'orientador':
                        $usuario = Orientador::factory()->create();
                        $user->orientador_id = $usuario->id;
                        break;
                }
                $user->save();
            }
        );
    }
}
