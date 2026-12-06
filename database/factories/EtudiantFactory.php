<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Etudiant>
 */
class EtudiantFactory extends Factory
{
    public function definition(): array
    {
        $sexe = fake()->randomElement(['Masculin', 'Féminin']);

        return [
            'matricule' => fake()->unique()->bothify('ETU####'),

            'nom' => fake()->lastName(),

            'prénom' => $sexe === 'Masculin'
                ? fake()->firstNameMale()
                : fake()->firstNameFemale(),

            'date_de_naissance' => fake()->dateTimeBetween('-30 years', '-16 years')
                                           ->format('Y-m-d'),

    'photo' => UploadedFile::fake()->image('photo.jpg'),

            'num' => fake()->phoneNumber(),

            'adresse' => fake()->address(),

            'parent1_nom' => fake()->name(),

            'parent1_tel' => fake()->phoneNumber(),

            'parent2_nom' => fake()->optional()->name(),

            'parent2_tel' => fake()->optional()->phoneNumber(),

            'nationalité' => fake()->country(),

            'sexe' => $sexe,
        ];
    }
}