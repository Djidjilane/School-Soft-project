<?php

namespace Database\Factories;

use App\Models\ECUE;
use App\Models\Inscriptions;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * 
 */
class Ecue_InscriptionFactory extends Factory
{
    public function definition(): array
    {
        $note1 = fake()->optional()->randomFloat(2, 0, 20);
        $note2 = fake()->optional()->randomFloat(2, 0, 20);
        $examen = fake()->optional()->randomFloat(2, 0, 20);

        $moyenne = null;

        if ($note1 !== null && $note2 !== null && $examen !== null) {
            $moyenne = (($note1 + $note2) / 2 * 0.4) 
                     + ($examen * 0.6);
        }

        return [
            'idECUE' => ECUE::factory(),

            'idInscription' => Inscriptions::factory(),

            'note1_controle_continu' => $note1,

            'note2_controle_continu' => $note2,

            'note_examen_terminal' => $examen,

            'note_rattrapage' => fake()->optional()
                                       ->randomFloat(2, 0, 20),

            'date_evaluation' => fake()->date(),

            'note_reprise' => fake()->optional()
                                    ->randomFloat(2, 0, 20),

            'est_reprise' => fake()->boolean(),

            'moyenne' => $moyenne,
        ];
    }
}