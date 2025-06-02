<?php

namespace Database\Seeders;

use App\Models\Aluno;
use App\Models\Defesa;
use App\Models\Documento;
use App\Models\Orientador;
use App\Models\Tcc;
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
                fn(Sequence $sequence) => ['aluno_id' => Aluno::all()->random(), 'orientador_id' => Orientador::all()->random()]
            )
        )
            ->has(Documento::factory()->count(5), 'documentos')
            ->has(Defesa::factory(), 'defesas')
            ->create();
    }
}
