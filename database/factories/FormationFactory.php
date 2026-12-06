<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Formation>
 */
class FormationFactory extends Factory
{
    public function definition(): array
    {
        $cycle = fake()->randomElement(['Licence', 'Master']);

        $niveau = match ($cycle) {
            'Licence' => fake()->numberBetween(1, 3),
            'Master' => fake()->numberBetween(1, 2),
        };

        return [
            'nom' => fake()->randomElement([
                'Informatique',
                'Mathématiques',
                'Physique',
                'Chimie',
                'Biologie',
                'Économie',
                'Gestion',
                'Droit',
                'Génie Civil',
                'Télécommunications',
            ]),

            'cycle' => $cycle,

            'niveau' => $niveau,

            'désignation' => "{$cycle} {$niveau} " .
                fake()->randomElement([
                    'Informatique',
                    'Mathématiques',
                    'Physique',
                    'Gestion',
                ]),
        ];
    }
}