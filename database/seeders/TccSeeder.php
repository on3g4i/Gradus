<?php

namespace Database\Seeders;

use App\Models\Aluno;
use App\Models\Defesa;
use App\Models\Documento;
use App\Models\Orientador;
use App\Models\Tcc;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class TccSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        Tcc::factory()->count(10)->state(
            new Sequence(
                fn(Sequence $sequence) => [
                    'aluno_id' => User::where('tipo_usuario', '=', 'aluno')->get()->random(),
                    'orientador_id' => User::where('tipo_usuario', '=', 'orientador')->get()->random()
                ]
            )
        )
            ->has(Defesa::factory(), 'defesas')
            ->create();
    }
}
