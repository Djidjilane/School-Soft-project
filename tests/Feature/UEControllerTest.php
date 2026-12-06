<?php

namespace Tests\Feature;

use App\Models\ECUE;
use Tests\TestCase;
use App\Models\UE;
use App\Models\Formation;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UEControllerTest extends TestCase
{
    use RefreshDatabase;


    public function test_une_ue_peut_etre_creee(): void
    {
        // Connexion administrateur
        $this->connecterAdmin();

        $this->assertAuthenticated();


        // Création d'une formation nécessaire pour l'UE
        $formation = Formation::factory()->create([
            'nom' => 'Informatique',
            'cycle' => 'Licence',
            'niveau' => 1,
        ]);


        // Envoi du formulaire de création
        $response = $this->post(route('ue.store'), [

            'code' => 'UE001',

            'nom' => 'Algorithmique',

            'crédits' => 4,

            'semestre' => 1,

            'typeUE' => 'Fondamentale',

            'idFormation' => $formation->id,

        ]);


        // Vérifie la redirection après création
        $response->assertStatus(302);


        // Vérifie que l'UE existe dans la base
        $this->assertDatabaseHas('ues', [

            'code' => 'UE001',

            'nom' => 'Algorithmique',

            'idFormation' => $formation->id,

        ]);
    }
    public function test_la_liste_des_ues_est_affichee(): void
{
    $this->connecterAdmin();

    UE::factory()->count(5)->create();


    $response = $this->get(route('ue.index'));


    $response->assertStatus(200);

    $response->assertViewIs('UE.index');

    $response->assertViewHas('ue');
}
public function test_creation_ue_echoue_si_les_donnees_sont_invalides(): void
{
    $this->connecterAdmin();


    $response = $this->post(route('ue.store'), [

        'code' => '',

        'nom' => '',

        'crédits' => -1,

        'semestre' => 20,

        'typeUE' => 'Invalide',

    ]);


    $response->assertSessionHasErrors([
        'code',
        'nom',
        'crédits',
        'semestre',
        'typeUE',
        'idFormation'
    ]);
}
public function test_le_formulaire_de_modification_est_affiche(): void
{
    $this->connecterAdmin();


    $ue = UE::factory()->create();


    $response = $this->get(route('ue.edit',$ue->id));


    $response->assertStatus(200);

    $response->assertViewIs('UE.edit');

    $response->assertViewHas([
        'ue',
        'formation'
    ]);
}
public function test_une_ue_peut_etre_modifiee(): void
{
    $this->connecterAdmin();


    $formation = Formation::factory()->create([
        'cycle'=>'Licence',
        'niveau'=>1
    ]);


    $ue = UE::factory()->create([
        'idFormation'=>$formation->id,
        'semestre'=>1
    ]);



    $response = $this->put(route('ue.update',$ue->id), [

        'code'=>'UE-MODIF',

        'nom'=>'Programmation avancée',

        'crédits'=>5,

        'semestre'=>1,

        'typeUE'=>'Spécialité',

        'idFormation'=>$formation->id,

    ]);


    $response->assertRedirect(route('ue.index'));


    $this->assertDatabaseHas('ues',[
        'code'=>'UE-MODIF',
        'nom'=>'Programmation avancée'
    ]);
}
public function test_les_ecues_d_une_ue_peuvent_etre_affichees(): void
{
    $this->connecterAdmin();


    $ue = UE::factory()->create();


    $response = $this->get(route('ue.ecues',$ue->id));


    $response->assertStatus(200);

    $response->assertViewIs('ue.ecues');

    $response->assertViewHas('ue');
}
public function test_le_formulaire_d_association_est_affiche()
{
    $this->connecterAdmin();

    $formation = Formation::factory()->create([
        'cycle' => 'Licence',
        'niveau' => 3,
    ]);

    $ue = UE::factory()->create([
        'idFormation' => $formation->id,
        'semestre' => 5,
    ]);

    $response = $this->get(route('ue_ecue.associe', $ue->id));

    $response->assertStatus(200);

    $response->assertViewHas('ue');
    $response->assertViewHas('ecues');
}
public function test_un_ecue_peut_etre_associe_a_une_ue()
{
    $this->connecterAdmin();

    $formation = Formation::factory()->create([
        'cycle' => 'Licence',
        'niveau' => 3,
    ]);

    $ue = UE::factory()->create([
        'idFormation' => $formation->id,
        'semestre' => 5,
    ]);

    $ecue = ECUE::factory()->create();

    $response = $this->post(route('ue_ecue.save', $ue->id), [
        'idECUE' => $ecue->id,
        'nbrHcours' => 30,
        'nbrHTD' => 15,
        'nbrHTPE' => 10,
        'crédits_ecue' => 4,
    ]);

    $response->assertRedirect(route('ue_ecue.index'));

    $this->assertDatabaseHas('u_e__u_c_u_e_s', [
        'idUE' => $ue->id,
        'idECUE' => $ecue->id,
    ]);
}
public function test_association_ecue_echoue_si_donnees_invalides()
{
    $this->connecterAdmin();

    $formation = Formation::factory()->create([
        'cycle' => 'Licence',
        'niveau' => 3,
    ]);

    $ue = UE::factory()->create([
        'idFormation' => $formation->id,
        'semestre' => 5,
    ]);

    $response = $this->from(route('ue_ecue.associe', $ue->id))
        ->post(route('ue_ecue.save', $ue->id), []);

    $response->assertRedirect(route('ue_ecue.associe', $ue->id));

    $response->assertSessionHasErrors([
        'idECUE',
        'nbrHcours',
        'nbrHTD',
        'nbrHTPE',
        'crédits_ecue',
    ]);
}
}