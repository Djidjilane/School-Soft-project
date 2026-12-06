<?php

namespace Database\Factories;

use App\Models\Etudiant;
use App\Models\Formation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 *
 */
class InscriptionsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date_inscription' => fake()->dateTimeBetween('-2 years', 'now')
                                        ->format('Y-m-d'),

            'année_scolaire' => fake()->randomElement([
                '2024-2025',
                '2025-2026',
                '2026-2027',
            ]),

            'etat' => fake()->randomElement([
                'nouveau',
                'redoublement',
                'reprise',
            ]),

            'modalité_paiement' => fake()->randomElement([
                'Payant',
                'Bourse',
                'Demi_Bourse',
            ]),

            'idFormation' => Formation::factory(),

            'idEtudiant' => Etudiant::factory(),
        ];
    }
}