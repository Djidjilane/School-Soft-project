<?php

namespace Database\Factories;

use App\Models\UE;
use App\Models\ECUE;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UE_UCUE>
 */
class UE_UCUEFactory extends Factory
{
    public function definition(): array
    {
        return [
            'idUE' => UE::factory(),

            'idECUE' => ECUE::factory(),

            'nbrHcours' => fake()->numberBetween(20, 100),

            'nbrHTD' => fake()->numberBetween(10, 30),

            'nbrHTPE' => fake()->numberBetween(10, 20),

            'crédits_ecue' => fake()->numberBetween(1, 6),
        ];
    }
}