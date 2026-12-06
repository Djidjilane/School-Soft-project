<?php

namespace Tests\Feature;

use App\Models\ECUE;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ECUEControllerTest extends TestCase
{
      public function test_une_ecue_peut_etre_creee(): void
    {
        $this->connecterAdmin();



        $response = $this->post(route('ecue.store'), [

            'nom' => 'Programmation Orientée Objet',

            'référence' => 'POO001',

        ]);


        $response->assertStatus(302);


        $this->assertDatabaseHas('e_c_u_e_s', [

            'nom' => 'Programmation Orientée Objet',

            'référence' => 'POO001',

        ]);
    }
public function test_la_liste_des_ecues_est_affichee(): void
{
    $this->connecterAdmin();


    ECUE::factory()->count(5)->create();


    $response = $this->get(route('ecue.index'));


    $response->assertStatus(200);

    $response->assertViewIs('ecue.index');

    $response->assertViewHas('ecue');
}
public function test_le_formulaire_de_creation_ecue_est_affiche(): void
{
    $this->connecterAdmin();


    $response = $this->get(route('ecue.create'));


    $response->assertStatus(200);

    $response->assertViewIs('ecue.create');
}
public function test_creation_ecue_echoue_si_donnees_invalides(): void
{
    $this->connecterAdmin();


    $response = $this->post(route('ecue.store'), [

        'nom' => '',

        'référence' => '',

    ]);


    $response->assertSessionHasErrors([
        'nom',
        'référence'
    ]);
}
public function test_une_ecue_peut_etre_modifiee(): void
{
    $this->connecterAdmin();


    $ecue = ECUE::factory()->create();



    $response = $this->put(route('ecue.update',$ecue->id), [

        'nom' => 'Architecture Logicielle',

        'référence' => 'ARCH001',

    ]);



    $response->assertRedirect(route('ecue.index'));



    $this->assertDatabaseHas('e_c_u_e_s',[

        'nom'=>'Architecture Logicielle',

        'référence'=>'ARCH001',

    ]);
}
public function test_une_ecue_peut_etre_supprimee(): void
{
    $this->connecterAdmin();


    $ecue = ECUE::factory()->create();



    $response = $this->delete(route('ecue.destroy',$ecue->id));



    $response->assertRedirect(route('ecue.index'));



    $this->assertDatabaseMissing('e_c_u_e_s',[

        'id'=>$ecue->id

    ]);
}
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
