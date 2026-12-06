<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use Tests\TestCase;

class EtudiantControllerTest extends TestCase
{
    public function test_un_etudiant_peut_etre_cree()
{
    Storage::fake('public');

    $this->connecterAdmin();

    $response = $this->post(route('etudiant.store'), [
        'matricule' => 'ETU001',
        'nom' => 'Sanda',
        'prénom' => 'Djilâne',
        'date_de_naissance' => '2004-05-20',
        'num' => '97000000',
        'adresse' => 'Cotonou',
        'parent1_nom' => 'Papa',
        'parent1_tel' => '96000000',
        'parent2_nom' => 'Maman',
        'parent2_tel' => '95000000',
        'nationalité' => 'Béninoise',
        'sexe' => 'Féminin',
            'photo' => UploadedFile::fake()->image('photo.jpg'),

    ]);

    $response->assertRedirect(route('etudiant.index'));

    $this->assertDatabaseHas('etudiants', [
        'matricule' => 'ETU001',
    ]);
}
public function test_la_liste_des_etudiants_est_affichee()
{
    $this->connecterAdmin();

    Etudiant::factory()->count(3)->create();

    $response = $this->get(route('etudiant.index'));

    $response->assertStatus(200);

    $response->assertViewHas('etudiants');
}
public function test_le_formulaire_de_creation_est_affiche()
{
    $this->connecterAdmin();

    $response = $this->get(route('etudiant.create'));

    $response->assertStatus(200);
}
public function test_creation_etudiant_echoue_si_donnees_invalides()
{
    $this->connecterAdmin();

    $response = $this->from(route('etudiant.create'))
        ->post(route('etudiant.store'), []);

    $response->assertRedirect(route('etudiant.create'));

    $response->assertSessionHasErrors([
        'matricule',
        'nom',
        'prénom',
        'date_de_naissance',
        'num',
        'adresse',
        'nationalité',
        'sexe',
    ]);
}
public function test_un_etudiant_peut_etre_modifie()
{
    $this->connecterAdmin();

    $etudiant = Etudiant::factory()->create();

    $response = $this->put(route('etudiant.update', $etudiant), [
        'matricule' => $etudiant->matricule,
        'nom' => 'Nouveau Nom',
        'prénom' => 'Nouveau Prénom',
        'date_de_naissance' => '2002-01-01',
        'num' => '97000000',
        'adresse' => 'Porto-Novo',
        'parent1_nom' => 'Papa',
        'parent1_tel' => '96000000',
        'parent2_nom' => 'Maman',
        'parent2_tel' => '95000000',
        'nationalité' => 'Béninoise',
        'sexe' => 'Masculin',
    ]);

    $response->assertRedirect(route('etudiant.index'));

    $this->assertDatabaseHas('etudiants', [
        'id' => $etudiant->id,
        'nom' => 'Nouveau Nom',
    ]);
}
public function test_un_etudiant_peut_etre_supprime()
{
    $this->connecterAdmin();

    $etudiant = Etudiant::factory()->create();

    $response = $this->delete(route('etudiant.destroy', $etudiant));

    $response->assertRedirect(route('etudiant.index'));

    $this->assertDatabaseMissing('etudiants', [
        'id' => $etudiant->id,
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
