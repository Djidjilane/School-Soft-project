<?php

namespace App\Services;

class NoteService
{
    /**
     * Calculer la moyenne d'un ECUE
     *
     * Règle :
     * - devoir + examen présents : (devoir + examen) / 2
     * - seulement examen présent : examen
     * - seulement devoir présent : devoir
     * - aucune note : null
     */
    public function calculerMoyenneECUE($devoir, $examen)
    {
        // Aucune note
        if ($devoir === null && $examen === null) {
            return null;
        }

        // Seulement examen
        if ($devoir === null) {
            return $examen;
        }

        // Seulement devoir
        if ($examen === null) {
            return $devoir;
        }

        // Les deux notes existent
        return ($devoir + $examen) / 2;
    }


    /**
     * Calcul avec rattrapage
     */
    public function calculerMoyenneAvecRattrapage($note)
    {
        if (!$note) {
            return null;
        }


        // Moyenne normale
        $moyenne = $note->moyenne;


        // Pas de rattrapage
        if ($note->note_rattrapage === null) {
            return $moyenne;
        }


        // L'étudiant a déjà validé
        if ($moyenne >= 10) {
            return $moyenne;
        }


        // Sinon le rattrapage remplace la moyenne
        return $note->note_rattrapage;
    }



    /**
     * Vérifier qu'une note est correcte
     */
    public function noteValide($note)
    {
        // absence autorisée
        if ($note === -1) {
            return true;
        }

        return $note >= 0 && $note <= 20;
    }



    /**
     * Vérifier validation UE
     */
    public function ueValidee($moyenne)
    {
        return $moyenne !== null && $moyenne >= 10;
    }



    /**
     * Calculer moyenne pondérée d'une UE
     *
     * Exemple :
     * ECUE1 : 15 avec 2 crédits
     * ECUE2 : 10 avec 4 crédits
     *
     * (15*2 + 10*4) / 6
     */
    public function calculerMoyenneUE($ecues)
    {
        $totalPoints = 0;
        $totalCredits = 0;


        foreach ($ecues as $ecue) {

            if ($ecue['moyenne'] !== null) {

                $totalPoints += 
                    $ecue['moyenne'] * $ecue['credits'];

                $totalCredits += $ecue['credits'];
            }
        }


        if ($totalCredits == 0) {
            return null;
        }


        return $totalPoints / $totalCredits;
    }



    /**
     * Calculer les crédits validés
     */
    public function calculerCreditsValides($ues)
    {
        $total = 0;


        foreach ($ues as $ue) {

            if ($ue['valide']) {
                $total += $ue['credits'];
            }

        }


        return $total;
    }



    /**
     * Déterminer le statut annuel
     */
    public function determinerStatutAnnuel($taux)
    {
        if ($taux >= 70) {

            return [
                'statut' => 'admis',
                'message' => 'Admis en année supérieure',
                'couleur' => 'success'
            ];

        }


        return [
            'statut' => 'non_admis',
            'message' => 'Non admis',
            'couleur' => 'danger'
        ];
    }
}