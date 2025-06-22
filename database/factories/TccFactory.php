<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tcc>
 */
class TccFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'termo_url'=>fake()->filePath(),
            'historico_url'=>fake()->filePath(),
            'solicitacao_url'=>fake()->filePath(),
            'nome_projeto'=>fake()->word()
        ];
    }

}
