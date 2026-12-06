<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Inscriptions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InscriptionControllerTest extends TestCase
{
    
    public function test_admin_peut_creer_une_inscription()
    {
            Storage::fake('public');

        // Connexion avec un utilisateur admin
        $this->connecterAdmin();


        // Création des données nécessaires
        $etudiant = Etudiant::factory()->create();

        $formation = Formation::factory()->create();


        // Données envoyées au store()
        $data = [
            'idEtudiant' => $etudiant->id,
            'idFormation' => $formation->id,

            'date_inscription' => '2026-01-10',

            'année_scolaire' => '2026-2027',

            'modalité_paiement' => 'Payant',

            'etat' => 'nouveau',
        ];


        // Appel du contrôleur
        $response = $this->post(
            route('inscription.store'),
            $data
        );


        // Vérifie la redirection
        $response->assertRedirect(
            route('inscription.index')
        );


        // Vérifie l'insertion en base
        $this->assertDatabaseHas('inscriptions', [
            'idEtudiant' => $etudiant->id,
            'idFormation' => $formation->id,
            'année_scolaire' => '2026-2027',
            'modalité_paiement' => 'Payant',
            'etat' => 'nouveau',
        ]);
    }




    public function test_inscription__champs_vides_est_refusee()
    {
        // Connexion admin
        $this->connecterAdmin();


        $response = $this->post(
            route('inscription.store'),
            []
        );


        $response->assertSessionHasErrors([
            'idEtudiant',
            'idFormation',
            'date_inscription',
            'année_scolaire',
            'modalité_paiement',
            'etat',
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
    public function test_la_liste_des_inscriptions_est_affichee(): void
{
    $this->connecterAdmin();

    Inscriptions::factory()->count(5)->create();

    $response = $this->get(route('inscription.index'));

    $response->assertStatus(200);
    $response->assertViewIs('inscription.index');
    $response->assertViewHas('inscriptions');
}
public function test_le_formulaire_de_creation_est_affiche(): void
{
    $this->connecterAdmin();

    $response = $this->get(route('inscription.create'));

    $response->assertStatus(200);
    $response->assertViewIs('inscription.create');
}
public function test_une_inscription_peut_etre_modifiee(): void
{
    $this->connecterAdmin();

    $inscription = Inscriptions::factory()->create();

    $nouvelleFormation = Formation::factory()->create();

    $response = $this->put(route('inscription.update', $inscription->id), [
        'idEtudiant' => $inscription->idEtudiant,
        'idFormation' => $nouvelleFormation->id,
        'date_inscription' => '2026-09-01',
        'annee_scolaire' => '2026-2027',
        'modalite_paiement' => 'Bourse',
        'etat' => 'reprise',
    ]);

    $response->assertRedirect(route('inscription.index'));

    $this->assertDatabaseHas('inscriptions', [
        'id' => $inscription->id,
        'idFormation' => $nouvelleFormation->id,
        'etat' => 'reprise',
    ]);
}
public function test_une_inscription_peut_etre_supprimee(): void
{
    $this->connecterAdmin();

    $inscription = Inscriptions::factory()->create();

    $response = $this->delete(route('inscription.destroy', $inscription->id));

    $response->assertRedirect(route('inscription.index'));

    $this->assertDatabaseMissing('inscriptions', [
        'id' => $inscription->id,
    ]);
}

}
