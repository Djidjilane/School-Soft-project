<?php

namespace Database\Factories;

use App\Models\Formation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UE>
 */
class UEFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('UE###'),

            'nom' => fake()->randomElement([
                'Algorithmique',
                'Programmation Web',
                'Base de Données',
                'Réseaux',
                'Système d\'Exploitation',
                'Mathématiques',
                'Génie Logiciel',
                'Sécurité Informatique',
                'Intelligence Artificielle',
                'Architecture des Ordinateurs',
            ]),

            'crédits' => fake()->numberBetween(2, 6),

            'semestre' => fake()->randomElement([
                1,2,3,4,5,6,7,8,9,10
            ]),

            'typeUE' => fake()->randomElement([
                'Fondamentale',
                'Spécialité',
                'Méthodologie',
                'Culture Générale'
            ]),

            'est_valide' => fake()->boolean(),

            'idFormation' => Formation::factory(),
        ];
    }
}