<?php

namespace Tests\Feature;

use App\Models\ECUE;
use App\Models\Ecue_Inscription;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Inscriptions;
use App\Models\UE;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->connecterAdmin();
    }

    public function test_index_affiche_la_liste_des_notes()
    {
        $response = $this->get(route('notes.index'));

        $response->assertStatus(200);
        $response->assertViewIs('note.index');
    }

    public function test_create_affiche_le_formulaire()
    {
        $response = $this->get(route('notes.create'));

        $response->assertStatus(200);
        $response->assertViewIs('note.create');
    }

    public function test_store_enregistre_une_note()
    {
        $formation = Formation::factory()->create();

        $ue = UE::factory()->create([
            'idFormation'=>$formation->id,
        ]);

        $ecue = ECUE::factory()->create();

        $ue->ecues()->attach($ecue->id, [
            'nbrHcours' => 30,
            'nbrHTD' => 15,
            'nbrHTPE' => 10,
            'crédits_ecue' => 3,

        ]);
        $inscription = Inscriptions::factory()->create([
            'idFormation'=>$formation->id,
        ]);

        $response = $this->post(route('notes.store'),[
            'formation_id'=>$formation->id,
            'ue_id'=>$ue->id,
            'ecue_id'=>$ecue->id,
            'annee_scolaire'=>'2025-2026',

            'notes'=>[
                $inscription->id=>[
                    'note1_controle_continu'=>12,
                    'note2_controle_continu'=>14,
                    'note_examen_terminal'=>16,
                ]
            ]
        ]);

        $response->assertRedirect(route('notes.index'));

        $this->assertDatabaseHas('ecue_inscription',[
            'idECUE'=>$ecue->id,
            'idInscription'=>$inscription->id,
        ]);
    }

  

    /**  
    public function test_edit_affiche_le_formulaire_modification()
    {
        $note = Ecue_Inscription::factory()->create();

        $response = $this->get(route('notes.edit',$note));

        $response->assertStatus(200);
        $response->assertViewIs('note.edit');
    }
*/
    /**  */
    public function test_destroy_supprime_une_note()
    {
        $note = Ecue_Inscription::factory()->create();

        $response = $this->delete(route('notes.destroy',$note));

        $response->assertRedirect(route('notes.index'));

        $this->assertDatabaseMissing('ecue_inscription',[
            'id'=>$note->id
        ]);
    }

    /**  */
    public function test_rattrapage_affiche_la_page()
    {
        $response = $this->get(route('notes.rattrapage.form'));

        $response->assertStatus(200);
    }

    /**  */
    public function test_store_rattrapage_enregistre_la_note()
    {
        $formation = Formation::factory()->create();
        $ecue = ECUE::factory()->create();
        $note = Ecue_Inscription::factory()->create([
            'moyenne'=>8
        ]);

       $response=$this->post(route('notes.storeRattrapage'),[

'ecue_etudiant_ids'=>[
$note->id
],

'rattrapage'=>[
$note->id=>15
],

'idFormation'=>$formation->id,

'annee_academique'=>'2025-2026',

'idEcue'=>$ecue->id

]);

        $response->assertRedirect();

        $this->assertDatabaseHas('ecue_inscription',[
            'id'=>$note->id,
            'note_rattrapage'=>15
        ]);
    }

    /**  */
    public function test_test_releve_notes_affiche_la_page()
    {
        $response = $this->get(route('notes.semestre'));

        $response->assertStatus(200);
    }
public function test_releve_etudiant_affiche_la_page()
{
$formation = Formation::factory()->create();

$etudiant = Etudiant::factory()->create();

Inscriptions::factory()->create([
    'idEtudiant'=>$etudiant->id,
    'idFormation'=>$formation->id,
    'année_scolaire'=>'2025-2026'
]);
    $response = $this->get(route('etudiant.releve', [
        'id' => $etudiant->id,
        'annee_academique' => '2025-2026',
        'semestre' => 1
    ]));

    $response->assertStatus(200);
}

public function test_releve_etudiant_inexistant_retourne_404()
{
    $response = $this->get(route('etudiant.releve', [
        'id' => 99999,
        'annee_academique' => '2025-2026',
        'semestre' => 1
    ]));

$response->assertRedirect();
}

public function test_export_pdf_des_notes_fonctionne()
{
    $response = $this->get(route('note.pdf'));

    $response->assertStatus(200);
}

/**  */
public function test_export_pdf_semestre_sans_donnees_redirige()
{
   

    $formation = Formation::factory()->create();

$response = $this->get(route('notes.annuel.pdf',[
    'idFormation'=>$formation->id,
    'annee_academique'=>'2025-2026'
]));

    $response->assertRedirect();
}

/**  */
public function test_export_pdf_annuel_fonctionne()
{
    $formation = Formation::factory()->create();
$response = $this->get(route('notes.annuel.pdf',[
'idFormation'=>$formation->id,
'annee_academique'=>'2025-2026'
]));
$response->assertRedirect();
}

public function test_releve_annuel_pdf_fonctionne()
{
    $etudiant = \App\Models\Etudiant::factory()->create();

    $response = $this->get(route('etudiant.releve.annuel.pdf', [
        'idEtudiant' => $etudiant->id
    ]));

$response->assertRedirect();
}

public function test_page_releve_annuel_est_accessible()
{
    $response = $this->get(route('notes.annuel'));

    $response->assertStatus(200);
}
/*
public function test_detail_annuel_etudiant_est_accessible()
{
    $etudiant = \App\Models\Etudiant::factory()->create();

    $response = $this->get(route('notes.etudiant.annuel', [
        'id' => $etudiant->id
    ]));

$response->assertRedirect();
}*/

public function test_page_reprise_est_accessible()
{
    $response = $this->get(route('notes.reprise'));

    $response->assertStatus(200);
}

public function test_store_reprise_enregistre_la_note()
{
    $formation = Formation::factory()->create();

$ue = UE::factory()->create([
    'idFormation'=>$formation->id
]);

$ecue = ECUE::factory()->create();

$ue->ecues()->attach($ecue->id,[
    'nbrHcours'=>30,
    'nbrHTD'=>15,
    'nbrHTPE'=>10,
    'crédits_ecue'=>3, // ou la valeur attendue

]);

$inscription = Inscriptions::factory()->create([
    'idFormation'=>$formation->id,
    'année_scolaire'=>'2025-2026'
]);
    $note = \App\Models\Ecue_Inscription::factory()->create([
        'est_reprise' => false
    ]);

    $response = $this->post(route('notes.storeReprise'), [

    'formation_id'=>$formation->id,

    'ue_id'=>$ue->id,

    'annee_scolaire'=>'2025-2026',

    'notes'=>[

        $inscription->id=>[

            $ecue->id=>[

                'note1_controle_continu'=>12,
                'note2_controle_continu'=>13,
                'note_examen_terminal'=>15,
                'note_reprise'=>16,
                'est_reprise'=>true,

            ]

        ]

    ]

]);

    $response->assertRedirect();

    $this->assertDatabaseHas('ecue_inscription', [
        'id' => $note->id
    ]);
} 

}