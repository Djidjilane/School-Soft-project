<?php

namespace Tests\Feature;

use App\Models\ECUE;
use App\Models\Formation;
use App\Models\UE;
use App\Models\UE_UCUE;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UE_ECUEControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_une_association_ue_ecue_peut_etre_creee()
{
    $this->connecterAdmin();

    $formation = Formation::factory()->create();

    $ue = UE::factory()->create([
        'idFormation' => $formation->id,
    ]);

    $ecue = ECUE::factory()->create();

    $response = $this->post(route('ue_ecue.store'), [
        'idUE' => $ue->id,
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
public function test_la_liste_des_associations_est_affichee()
{
    $this->connecterAdmin();

    $association = UE_UCUE::factory()->create();

    $response = $this->get(route('ue_ecue.index'));

    $response->assertStatus(200);

    $response->assertViewHas('ue_ecue');
}
public function test_une_association_peut_etre_modifiee()
{
    $this->connecterAdmin();

    $association = UE_UCUE::factory()->create();

    $response = $this->put(route('ue_ecue.update', $association), [
        'nbrHcours' => 50,
        'nbrHTD' => 20,
        'nbrHTPE' => 15,
        'crédits_ecue' => 6,
    ]);

    $response->assertRedirect(route('ue_ecue.index'));

    $this->assertDatabaseHas('u_e__u_c_u_e_s', [
        'id' => $association->id,
        'nbrHcours' => 50,
        'crédits_ecue' => 6,
    ]);
}
public function test_une_association_peut_etre_supprimee()
{
    $this->connecterAdmin();

    $association = UE_UCUE::factory()->create();

    $response = $this->delete(route('ue_ecue.destroy', $association));

    $response->assertRedirect(route('ue_ecue.index'));

    $this->assertDatabaseMissing('u_e__u_c_u_e_s', [
        'id' => $association->id,
    ]);
}

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
