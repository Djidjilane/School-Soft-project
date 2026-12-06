<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ECUE>
 */
class ECUEFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->randomElement([
                'Programmation Orientée Objet',
                'Programmation Web',
                'Base de Données',
                'Réseaux Informatiques',
                'Systèmes d\'Exploitation',
                'Algorithmique',
                'Intelligence Artificielle',
                'Développement Mobile',
                'Sécurité Informatique',
                'Administration Système',
                'Génie Logiciel',
                'Analyse Numérique',
            ]),

            'référence' => fake()->unique()->bothify('ECUE###'),
        ];
    }
}