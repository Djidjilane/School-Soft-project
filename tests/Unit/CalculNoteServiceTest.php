<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\NoteService;
use stdClass;

class CalculNoteServiceTest extends TestCase
{
    private NoteService $service;


    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new NoteService();
    }


    /**
     * Test calcul moyenne avec devoir + examen
     */
    public function test_calcul_moyenne_avec_devoir_et_examen()
    {
        $resultat = $this->service->calculerMoyenneECUE(12, 16);

        $this->assertEquals(14, $resultat);
    }


    /**
     * Test seulement examen disponible
     */
    public function test_calcul_moyenne_avec_seulement_examen()
    {
        $resultat = $this->service->calculerMoyenneECUE(null, 15);

        $this->assertEquals(15, $resultat);
    }


    /**
     * Test seulement devoir disponible
     */
    public function test_calcul_moyenne_avec_seulement_devoir()
    {
        $resultat = $this->service->calculerMoyenneECUE(14, null);

        $this->assertEquals(14, $resultat);
    }


    /**
     * Test aucune note
     */
    public function test_calcul_moyenne_sans_note()
    {
        $resultat = $this->service->calculerMoyenneECUE(null, null);

        $this->assertNull($resultat);
    }



    /**
     * Test rattrapage avec moyenne insuffisante
     */
    public function test_rattrapage_remplace_moyenne_si_non_validee()
    {
        $note = new stdClass();

        $note->moyenne = 8;
        $note->note_rattrapage = 13;


        $resultat = $this->service->calculerMoyenneAvecRattrapage($note);


        $this->assertEquals(13, $resultat);
    }



    /**
     * Test rattrapage ignoré si moyenne déjà validée
     */
    public function test_rattrapage_ignore_si_moyenne_superieure_a_10()
    {
        $note = new stdClass();

        $note->moyenne = 12;
        $note->note_rattrapage = 15;


        $resultat = $this->service->calculerMoyenneAvecRattrapage($note);


        $this->assertEquals(12, $resultat);
    }



    /**
     * Test note valide
     */
    public function test_note_comprise_entre_0_et_20_est_valide()
    {
        $this->assertTrue(
            $this->service->noteValide(15)
        );
    }



    /**
     * Test note supérieure à 20
     */
    public function test_note_superieure_a_20_est_invalide()
    {
        $this->assertFalse(
            $this->service->noteValide(21)
        );
    }



    /**
     * Test absence (-1)
     */
    public function test_absence_est_acceptee()
    {
        $this->assertTrue(
            $this->service->noteValide(-1)
        );
    }



    /**
     * Test validation UE
     */
    public function test_ue_validee_si_moyenne_superieure_ou_egale_a_10()
    {
        $this->assertTrue(
            $this->service->ueValidee(10)
        );
    }



    /**
     * Test UE non validée
     */
    public function test_ue_non_validee_si_moyenne_inferieure_a_10()
    {
        $this->assertFalse(
            $this->service->ueValidee(9)
        );
    }



    /**
     * Test moyenne pondérée UE
     */
    public function test_calcul_moyenne_ue()
    {
        $ecues = [
            [
                'moyenne' => 15,
                'credits' => 2
            ],
            [
                'moyenne' => 10,
                'credits' => 4
            ]
        ];


        $resultat = $this->service->calculerMoyenneUE($ecues);


        // (15*2 + 10*4) / 6 = 11.66
        $this->assertEquals(11.67, round($resultat, 2));
    }



    /**
     * Test calcul crédits validés
     */
    public function test_calcul_credits_valides()
    {
        $ues = [
            [
                'valide' => true,
                'credits' => 6
            ],
            [
                'valide' => false,
                'credits' => 4
            ],
            [
                'valide' => true,
                'credits' => 3
            ]
        ];


        $resultat = $this->service->calculerCreditsValides($ues);


        $this->assertEquals(9, $resultat);
    }



    /**
     * Test statut admis
     */
    public function test_etudiant_admis_si_taux_superieur_a_70()
    {
        $resultat = $this->service->determinerStatutAnnuel(75);


        $this->assertEquals(
            'admis',
            $resultat['statut']
        );
    }



    /**
     * Test statut non admis
     */
    public function test_etudiant_non_admis_si_taux_inferieur_a_70()
    {
        $resultat = $this->service->determinerStatutAnnuel(60);


        $this->assertEquals(
            'non_admis',
            $resultat['statut']
        );
    }
}