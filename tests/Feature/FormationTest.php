<?php

namespace Tests\Feature;
use App\Models\Formation;
use App\Models\User;
use App\Models\UE;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FormationTest extends TestCase
{
            use RefreshDatabase;

    /**
     * A basic feature test example.
     */

    public function test_une_formation_peut_etre_creee(): void
    {
       

        $this->connecterAdmin();

        $this->assertAuthenticated();

        $response = $this->post('/formation', [
            'nom' => 'Informatique',
            'niveau' => 3,
            'cycle' => 'Licence',
            'désignation' => 'Licence 3 Informatique',
        ]);
        $response->assertStatus(302);

        $this->assertDatabaseHas('formations', [
            'nom' => 'Informatique',
            'niveau' => 3,
        ]);
    }
   public function test_la_liste_des_formations_est_affichee(): void
{
    $this->connecterAdmin();

    Formation::create([
        'nom' => 'Informatique',
        'niveau' => 1,
        'cycle' => 'Licence',
        'désignation' => 'Licence 1 Informatique',
    ]);

    Formation::create([
        'nom' => 'Informatique',
        'niveau' => 2,
        'cycle' => 'Licence',
        'désignation' => 'Licence 2 Informatique',
    ]);

    Formation::create([
        'nom' => 'Informatique',
        'niveau' => 3,
        'cycle' => 'Licence',
        'désignation' => 'Licence 3 Informatique',
    ]);

    $response = $this->get('/formation');

    $response->assertStatus(200);

    // Vérifie que les données sont envoyées à la vue
    $response->assertSee('Informatique');
}
    public function test_une_formation_peut_etre_supprimee(): void
{
        $this->connecterAdmin();

$formation = Formation::create([
    'nom' => 'Informatique',
    'niveau' => 3,
    'cycle' => 'Licence',
    'désignation' => 'Licence 3 Informatique',
]);
    $response = $this->delete('/formation/'.$formation->id);

    $response->assertStatus(302);

    $this->assertDatabaseMissing('formations', [
        'id' => $formation->id,
    ]);
}
public function test_une_formation_peut_etre_modifiee(): void
{
            $this->connecterAdmin();

$formation = Formation::create([
    'nom' => 'Informatique',
    'niveau' => 1,
    'cycle' => 'Licence',
    'désignation' => 'Licence 1 Informatique',
]);
    $response = $this->put('/formation/'.$formation->id, [
        'nom' => 'Mathématiques',
        'niveau' => '2',
        'cycle' => 'Licence',
        'désignation' => 'Licence 2 Mathématiques',
    ]);

    $response->assertStatus(302);

    $this->assertDatabaseHas('formations', [
        'id' => $formation->id,
        'nom' => 'Mathématiques',
    ]);
}
public function test_la_liste_des_ue_dune_formation_est_affichee(): void
{
    $this->connecterAdmin();

    // Création de la formation
    $formation = Formation::create([
        'nom' => 'Informatique',
        'niveau' => 3,
        'cycle' => 'Licence',
        'désignation' => 'Licence 3 Informatique',
    ]);

    // Création de deux UE
    UE::create([
        'code' => 'INF301',
        'nom' => 'Programmation Web',
        'crédits' => 6,
        'semestre' => 5,
        'typeUE' => 'Fondamentale',
        'idFormation' => $formation->id,
    ]);

    UE::create([
        'code' => 'INF302',
        'nom' => 'Base de données',
        'crédits' => 5,
        'semestre' => 5,
        'typeUE' => 'Spécialité',
        'idFormation' => $formation->id,
    ]);

    $response = $this->get(route('formation.ue', $formation->id));

    $response->assertStatus(200);

    $response->assertViewIs('formation.ue');

    $response->assertViewHas('formation');

    $response->assertSee('Programmation Web');

    $response->assertSee('Base de données');
}
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
