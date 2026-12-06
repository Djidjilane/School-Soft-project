<?php

namespace App\Http\Controllers;

use App\Models\ECUE;
use App\Models\Ecue_Inscription;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\UE;
use App\Models\Inscriptions;
use App\Models\UEValidation;
use Illuminate\Http\Request;
use Illuminate\Support\FacadesLog;
use Barryvdh\DomPDF\Facade\Pdf;


use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class NoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view note')->only(['index','show']);

        $this->middleware(PermissionMiddleware::class . ':create note')->only(['create','store']);
        $this->middleware(PermissionMiddleware::class . ':edit note')->only(['edit','update']);
        $this->middleware(PermissionMiddleware::class . ':delete note')->only('destroy');
    }

    
    public function index(Request $request)
    {
        // Récupérer les années d'inscription distinctes depuis les inscriptions
        $annees = Inscriptions::select('année_scolaire')
            ->distinct()
            ->orderBy('année_scolaire', 'desc')
            ->pluck('année_scolaire')
            ->filter();
        
        // Récupérer toutes les formations
        $formations = Formation::orderBy('désignation')->get();
        
        // Initialiser les variables
        $ecues = collect();
        $ecuesByFormation = [];
        
        // Préparer les ECUEs par formation
        foreach ($formations as $formation) {
            $ecuesList = ECUE::whereHas('ues', function($query) use ($formation) {
                $query->where('idFormation', $formation->id);
            })->orderBy('nom')->get();
            
            $ecuesByFormation[$formation->id] = $ecuesList->pluck('nom', 'id')->toArray();
        }
        
        // Récupérer les ECUEs uniquement si une formation est sélectionnée
        if ($request->filled('idFormation')) {
            $ecues = ECUE::whereHas('ues', function($q) use ($request) {
                $q->where('idFormation', $request->idFormation);
            })->orderBy('nom')->get();
        }
        else {
            $ecues = collect(); // Collection vide si aucune formation
        }
        // Construire la requête avec les relations
        $query = Ecue_Inscription::with([
            'inscription.etudiant',
            'inscription.formation',  
            'ecue.ues'
        ]);
        
        // Appliquer les filtres si présents
        if ($request->filled('idFormation')) {
            $query->whereHas('inscription', function($q) use ($request) {
                $q->where('idFormation', $request->idFormation);
            });
        }
        
        if ($request->filled('annee_academique')) {
            $query->whereHas('inscription', function($q) use ($request) {
                $q->where('année_scolaire', $request->annee_academique);
            });
        }
        
        if ($request->filled('idEcue')) {
            $query->where('idECUE', $request->idEcue);
        }
        
        // Récupérer les résultats avec pagination
        $notes = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('note.index', compact('notes', 'annees', 'formations', 'ecues', 'ecuesByFormation'));
    }
    public function exportPDF(Request $request)
    {
        // Reprendre la même logique de requête que l'index
        $query = Ecue_Inscription::with([
            'inscription.etudiant',      // Étudiant via l'inscription
            'inscription.formation',     // Formation via l'inscription  
            'ecue.ues'                    // UE via l'ECUE
        ]);
        
        // Appliquer les filtres si présents
        if ($request->filled('idFormation')) {
            $query->whereHas('inscription', function($q) use ($request) {
                $q->where('idFormation', $request->idFormation);
            });
        }
        
        if ($request->filled('annee_academique')) {
            $query->whereHas('inscription', function($q) use ($request) {
                $q->where('année_scolaire', $request->annee_academique);
            });
        }
        
        if ($request->filled('idEcue')) {
            $query->where('idECUE', $request->idEcue);
        }
        

        // Récupérer toutes les notes (sans pagination)
        $notes = $query->orderBy('created_at', 'desc')->paginate(20);

        // Données pour l'en-tête du PDF
        $filters = [
            'formation' => $request->idFormation ? Formation::find($request->idFormation)->désignation ?? '' : '',
            'annee' => $request->annee_academique ?? '',
            'ecue' => $request->idEcue ? ECUE::find($request->idEcue)->nom ?? '' : ''
        ];

        // Générer le PDF
        $pdf = PDF::loadView('note.pdf', compact('notes', 'filters'));
        
        // Téléchargement direct
        return $pdf->download('notes_export_' . date('Y-m-d') . '.pdf');
    }
    



    


   
    
    public function create(Request $request)
    {
        $formations = Formation::all();
        $annees = Inscriptions::distinct()->pluck('année_scolaire');
        
        $formation = null;
        $ue = null;
        $ecue = null;
        $anneeScolaire = null;
        $inscriptions = collect();
        $notesExistantes = collect();

        if ($request->has(['formation_id', 'annee_scolaire', 'ue_id', 'ecue_id'])) {
            $request->validate([
                'formation_id' => 'required|exists:formations,id',
                'annee_scolaire' => 'required|string',
                'ue_id' => 'required|exists:ues,id',
                'ecue_id' => 'required|exists:e_c_u_e_s,id'
            ]);

            try {
                $formation = Formation::findOrFail($request->formation_id);
                $ue = UE::findOrFail($request->ue_id);
                $ecue = ECUE::findOrFail($request->ecue_id);
                $anneeScolaire = $request->annee_scolaire;

                // Récupérer les inscriptions
                $inscriptions = Inscriptions::with('etudiant')
                    ->where('idFormation', $request->formation_id)
                    ->where('année_scolaire', $request->annee_scolaire)
                    ->get();

                // Récupérer les notes existantes
                $notesExistantes = Ecue_Inscription::where('idECUE', $request->ecue_id)
                    ->whereIn('idInscription', $inscriptions->pluck('id'))
                    ->get()
                    ->keyBy('idInscription');

            } catch (\Exception $e) {
                return redirect()->route('notes.create')
                    ->with('error', 'Erreur lors du chargement des données: ' . $e->getMessage());
            }
        }

        return view('note.create', compact(
            'formations',
            'annees',
            'formation',
            'ue',
            'ecue',
            'anneeScolaire',
            'inscriptions',
            'notesExistantes'
        ));
    }
    public function getUes($formationId)
{
    try {
        Log::info("=== GET UES METHOD CALLED ===");
        Log::info("Formation ID: " . $formationId);

        $formation = Formation::with('UE')->find($formationId);

        if (!$formation) {
            Log::warning("Formation introuvable: " . $formationId);
            return response()->json([]);
        }

        Log::info("Formation trouvée: " . $formation->nom);

        $ues = $formation->UE; // ✅ ici est la clé

        Log::info("Nombre d'UE trouvées: " . $ues->count());

        $formattedUes = $ues->map(function ($ue) {
            return [
                'id'   => $ue->id,
                'text' => $ue->nom . ' (S' . ($ue->semestre ?? 1) . ')',
            ];
        });

        return response()->json($formattedUes);

    } catch (\Throwable $e) {
        Log::error('Erreur getUes: ' . $e->getMessage());
        Log::error('Ligne: ' . $e->getLine());
        return response()->json([]);
    }
}



        public function getEcues($ueId)
        {
            try {
                Log::info("getEcues called with UE ID: " . $ueId);
                
                // Vérifier d'abord si l'UE existe
                $ue = UE::find($ueId);
                
                if (!$ue) {
                    Log::warning("UE not found with ID: " . $ueId);
                    return response()->json([]);
                }
                
                // Méthode 1: Via la table pivot ue_ecue
                $ecues = $ue->ecues;
                
                Log::info("Found " . $ecues->count() . " ECUEs for UE: " . $ue->nom);
                
                $formattedEcues = $ecues->map(function($ecue) {
                    return [
                        'id' => $ecue->id,
                        'text' => $ecue->nom . ' (' . $ecue->référence . ')'
                    ];
                });
                
                return response()->json($formattedEcues);
                
            } catch (\Exception $e) {
                Log::error('Erreur dans getEcues: ' . $e->getMessage());
                Log::error('Stack trace: ' . $e->getTraceAsString());
                return response()->json([], 500);
            }
        }
    
      /**
 * Mettre à jour la validation d'une UE pour un étudiant
 */
public function store(Request $request)
{
    // Validation des données
    $request->validate([
        'ecue_id' => 'required|exists:e_c_u_e_s,id',
        'formation_id' => 'required|exists:formations,id',
        'annee_scolaire' => 'required|string',
        'ue_id' => 'required|exists:ues,id',
        'notes' => 'required|array',
        'notes.*.note1_controle_continu' => 'nullable|numeric|min:0|max:20',
        'notes.*.note2_controle_continu' => 'nullable|numeric|min:0|max:20',
        'notes.*.note_examen_terminal' => 'nullable|numeric|min:0|max:20',
        'notes.*.note_rattrapage' => 'nullable|numeric|min:0|max:20',
        'notes.*.date_evaluation' => 'nullable|date',
    ]);

    DB::beginTransaction();
    
    try {
        $results = [];
        $inscriptionsUpdated = 0;
        $ueValidationsToUpdate = []; // Stocker les UE à mettre à jour par inscription

        foreach ($request->notes as $inscriptionId => $noteData) {
            // Vérifier si l'inscription existe
            $inscription = Inscriptions::find($inscriptionId);
            if (!$inscription) {
                continue;
            }

            // Vérifier si des notes sont présentes
            $hasNotes = isset($noteData['note1_controle_continu']) ||
                       isset($noteData['note2_controle_continu']) ||
                       isset($noteData['note_examen_terminal']) ||
                       isset($noteData['note_rattrapage']);

            if ($hasNotes) {
                // Calculer la moyenne ECUE
                $moyenneECUE = $this->calculerMoyenneECUE($noteData);
                
                // Récupérer l'ECUE et ses UEs
                $ecue = ECUE::with('ues')->find($request->ecue_id);
                if (!$ecue) {
                    continue;
                }

                // Déterminer si l'ECUE est validé
                $estValideECUE = $moyenneECUE !== null && $moyenneECUE >= 10;
                
                // Enregistrer ou mettre à jour la note ECUE
                $ecueInscription = Ecue_Inscription::updateOrCreate(
                    [
                        'idInscription' => $inscriptionId,
                        'idECUE' => $request->ecue_id,
                    ],
                    [
                        'note1_controle_continu' => $noteData['note1_controle_continu'] ?? null,
                        'note2_controle_continu' => $noteData['note2_controle_continu'] ?? null,
                        'note_examen_terminal' => $noteData['note_examen_terminal'] ?? null,
                        'note_rattrapage' => $noteData['note_rattrapage'] ?? null,
                        'date_evaluation' => $noteData['date_evaluation'] ?? null,
                        'moyenne' => $moyenneECUE,
                        'est_reprise' => false, // Par défaut, on considère que ce n'est pas une reprise
                    ]
                );

                // Pour chaque UE associée à cet ECUE, marquer pour mise à jour
                foreach ($ecue->ues as $ue) {
                    if (!isset($ueValidationsToUpdate[$inscriptionId])) {
                        $ueValidationsToUpdate[$inscriptionId] = [];
                    }
                    $ueValidationsToUpdate[$inscriptionId][] = $ue->id;
                }

                $results[] = $inscriptionId;
                $inscriptionsUpdated++;
            } else {
                // Si aucune note n'est fournie, supprimer l'enregistrement existant s'il existe
                Ecue_Inscription::where('idInscription', $inscriptionId)
                    ->where('idECUE', $request->ecue_id)
                    ->delete();
                
                // Marquer les UEs pour mise à jour quand même
                $ecue = ECUE::with('ues')->find($request->ecue_id);
                if ($ecue) {
                    foreach ($ecue->ues as $ue) {
                        if (!isset($ueValidationsToUpdate[$inscriptionId])) {
                            $ueValidationsToUpdate[$inscriptionId] = [];
                        }
                        $ueValidationsToUpdate[$inscriptionId][] = $ue->id;
                    }
                }
            }
        }

        // Mettre à jour les validations d'UE pour toutes les inscriptions concernées
        foreach ($ueValidationsToUpdate as $inscriptionId => $ueIds) {
            foreach (array_unique($ueIds) as $ueId) {
                $this->mettreAJourUEValidation($inscriptionId, $ueId);
            }
        }

        DB::commit();
        
        return redirect()->route('notes.index')
            ->with('success', $inscriptionsUpdated . ' note(s) ont été enregistrée(s) avec succès.');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Erreur lors de l\'enregistrement des notes: ' . $e->getMessage());
        
        return redirect()->back()
            ->with('error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage())
            ->withInput();
    }
}

/**
 * Calcule la moyenne d'un ECUE à partir des notes
 */
private function calculerMoyenneECUE($notes)
{
    $note1 = isset($notes['note1_controle_continu']) ? (float)$notes['note1_controle_continu'] : null;
    $note2 = isset($notes['note2_controle_continu']) ? (float)$notes['note2_controle_continu'] : null;
    $noteExamen = isset($notes['note_examen_terminal']) ? (float)$notes['note_examen_terminal'] : null;
    $noteRattrapage = isset($notes['note_rattrapage']) ? (float)$notes['note_rattrapage'] : null;

    // Cas 1: Seulement note d'examen (pas de contrôle continu)
    if ($noteExamen !== null && $note1 === null && $note2 === null) {
        // Si rattrapage, prendre la meilleure note
        if ($noteRattrapage !== null) {
            return max($noteExamen, $noteRattrapage);
        }
        return $noteExamen;
    }

    // Cas 2: Contrôle continu partiel + examen
    if ($noteExamen !== null) {
        // Calcul de la moyenne du contrôle continu
        $moyenneContinu = null;
        
        if ($note1 !== null && $note2 !== null) {
            $moyenneContinu = ($note1 + $note2) / 2;
        } elseif ($note1 !== null) {
            $moyenneContinu = $note1;
        } elseif ($note2 !== null) {
            $moyenneContinu = $note2;
        }
        
        if ($moyenneContinu !== null) {
            // Calcul de la moyenne générale (40% CC, 60% Examen)
            $moyenneGenerale = ($moyenneContinu * 0.4) + ($noteExamen * 0.6);
            
            // Appliquer le rattrapage si présent
            if ($noteRattrapage !== null) {
                $moyenneGeneraleAvecRattrapage = ($moyenneContinu * 0.4) + ($noteRattrapage * 0.6);
                $moyenneGenerale = max($moyenneGenerale, $moyenneGeneraleAvecRattrapage);
            }
            
            return round($moyenneGenerale, 2);
        }
    }

    // Cas 3: Seulement contrôle continu (pas d'examen)
    if ($noteExamen === null) {
        if ($note1 !== null && $note2 !== null) {
            return round(($note1 + $note2) / 2, 2);
        } elseif ($note1 !== null) {
            return $note1;
        } elseif ($note2 !== null) {
            return $note2;
        }
    }

    return null;
}


public function mettreAJourUEValidation($inscriptionId, $ueId)
{
    try {
        Log::info("=== DÉBUT mettreAJourUEValidation ===");
        Log::info("Inscription ID: $inscriptionId, UE ID: $ueId");

        // 1. Récupérer l'UE avec ses ECUEs
        Log::info("1. Recherche de l'UE $ueId avec ses ECUEs...");
        $ue = UE::with(['ecues' => function($query) use ($inscriptionId) {
            $query->with(['ecue_inscriptions' => function($q) use ($inscriptionId) {
                $q->where('idInscription', $inscriptionId);
            }]);
        }])->find($ueId);

        if (!$ue) {
            Log::warning("UE $ueId non trouvée");
            return;
        }
        
        Log::info("UE trouvée: {$ue->nom} (ID: {$ue->id})");
        Log::info("Nombre d'ECUEs dans l'UE: " . $ue->ecues->count());

        // 2. Vérifier si tous les ECUEs ont des notes
        Log::info("2. Vérification des notes pour chaque ECUE...");
        $tousEcuesAvecNotes = true;
        $totalPoints = 0;
        $totalCredits = 0;
        $notesValides = true;

        foreach ($ue->ecues as $index => $ecue) {
           // Log::info("--- ECUE {$index+1}: {$ecue->nom} (ID: {$ecue->id}) ---");
            
           $note = $ecue->ecue_inscriptions->first(); // CHANGEMENT ICI
            
            if ($note) {
                Log::info("Note trouvée pour cet ECUE:");
                Log::info("  - Note1 CC: " . ($note->note1_controle_continu ?? 'null'));
                Log::info("  - Note2 CC: " . ($note->note2_controle_continu ?? 'null'));
                Log::info("  - Note examen: " . ($note->note_examen_terminal ?? 'null'));
                Log::info("  - Note rattrapage: " . ($note->note_rattrapage ?? 'null'));
                Log::info("  - Moyenne brute: " . ($note->moyenne ?? 'null'));
                Log::info("  - Moyenne finale (accesseur): " . $note->moyenneFinale);
            } else {
                Log::warning("AUCUNE note trouvée pour cet ECUE!");
            }
            
            if (!$note || $note->moyenneFinale === null) {
                Log::warning("ECUE {$ecue->id} sans note complète (note: " . ($note ? 'existe mais moyenneFinale null' : 'null') . ")");
                $tousEcuesAvecNotes = false;
                break;
            }
            
            $credits = $ecue->pivot->crédits_ecue ?? 1;
            Log::info("Crédits de cet ECUE: " . $credits);
            
            $moyenneECUE = $note->moyenneFinale;
            Log::info("Moyenne ECUE pour calcul: " . $moyenneECUE);
            
            $points = $moyenneECUE * $credits;
            $totalPoints += $points;
            $totalCredits += $credits;
            
            Log::info("Points ajoutés: {$moyenneECUE} × {$credits} = {$points}");
            Log::info("Total points cumulés: {$totalPoints}, Total crédits cumulés: {$totalCredits}");
            
            // Vérifier si l'ECUE est validé (≥ 10)
            if ($moyenneECUE < 10) {
                Log::info("ECUE {$ecue->id} NON validé (note: {$moyenneECUE} < 10)");
                $notesValides = false;
            } else {
                Log::info("ECUE {$ecue->id} validé (note: {$moyenneECUE} ≥ 10)");
            }
        }

        Log::info("=== RÉSUMÉ AVANT CALCUL ===");
        Log::info("Tous ECUEs avec notes complètes: " . ($tousEcuesAvecNotes ? 'OUI' : 'NON'));
        Log::info("Total points: {$totalPoints}");
        Log::info("Total crédits: {$totalCredits}");
        Log::info("Toutes notes valides (≥ 10): " . ($notesValides ? 'OUI' : 'NON'));

        // 3. Si tous les ECUEs ont des notes, calculer la moyenne UE
        if ($tousEcuesAvecNotes && $totalCredits > 0) {
            $moyenneUE = $totalPoints / $totalCredits;
            Log::info("Moyenne UE calculée: {$totalPoints} ÷ {$totalCredits} = {$moyenneUE}");
            
            
            // Arrondir la moyenne à 2 décimales
            $moyenneUEArrondie = round($moyenneUE, 2);
            Log::info("Moyenne UE arrondie: {$moyenneUEArrondie}");

            // 4. Déterminer si l'UE est en reprise (moyenne < 10)
            $estReprise = $moyenneUE < 10;
            Log::info("UE en reprise: " . ($estReprise ? 'OUI (moyenne < 10)' : 'NON (moyenne ≥ 10)'));
            
            // 5. Enregistrer dans UEValidation
            Log::info("5. Enregistrement dans UEValidation...");
            
            $ueValidation = UEValidation::updateOrCreate(
                [
                    'idUE' => $ueId,
                    'idInscription' => $inscriptionId
                ],
                [
                    'moyenne' => $moyenneUEArrondie,
                    'est_reprise' => $estReprise,
                    'updated_at' => now()
                ]
            );
            
            Log::info("UEValidation créée/mise à jour avec ID: " . $ueValidation->id);
            Log::info("Détails: moyenne={$ueValidation->moyenne}, est_reprise=" . ($ueValidation->est_reprise ? 'true' : 'false'));
            
        } else {
            // Si pas toutes les notes, supprimer l'enregistrement
            Log::warning("Conditions non remplies - Suppression de l'UEValidation si existe");
            Log::warning("Raison: " . (!$tousEcuesAvecNotes ? "Tous ECUEs n'ont pas de notes complètes" : "Total crédits = 0"));
            
            $deletedCount = UEValidation::where('idUE', $ueId)
                ->where('idInscription', $inscriptionId)
                ->delete();
                
            if ($deletedCount > 0) {
                Log::info("UEValidation supprimée (1 enregistrement supprimé)");
            } else {
                Log::info("Aucun UEValidation à supprimer (n'existait pas)");
            }
        }

        Log::info("=== FIN mettreAJourUEValidation ===\n");
        
    } catch (\Exception $e) {
        Log::error("ERREUR dans mettreAJourUEValidation: " . $e->getMessage());
        Log::error("Trace: " . $e->getTraceAsString());
    }
}

/**
 * Met à jour la validation d'une UE pour une inscription donnée
 *//*
public function mettreAJourUEValidation($inscriptionId, $ueId)
{
    try {
        // Récupérer l'UE avec ses ECUEs et les notes de l'inscription
        $ue = UE::with(['ecues' => function($query) use ($inscriptionId) {
            $query->with(['ecue_inscriptions' => function($q) use ($inscriptionId) {
                $q->where('idInscription', $inscriptionId);
            }]);
        }])->find($ueId);

        if (!$ue) {
            return;
        }

        // Variables pour le calcul
        $tousEcuesAvecNotes = true;
        $totalPoints = 0;
        $totalCredits = 0;
        $ecuesValides = true;

        foreach ($ue->ecues as $ecue) {
            $noteECUE = $ecue->ecue_inscriptions->first();
            $credits = $ecue->pivot->crédits_ecue ?? 1;
            
            // Vérifier si l'ECUE a une note
            if (!$noteECUE || $noteECUE->moyenneFinale === null) {
                $tousEcuesAvecNotes = false;
                break;
            }
            
            $moyenneECUE = $noteECUE->moyenneFinale;
            $totalPoints += $moyenneECUE * $credits;
            $totalCredits += $credits;
            
            // Vérifier si l'ECUE est validé (≥ 10)
            if ($moyenneECUE < 10) {
                $ecuesValides = false;
            }
        }

        // Si tous les ECUEs ont des notes, calculer et enregistrer la moyenne de l'UE
        if ($tousEcuesAvecNotes && $totalCredits > 0) {
            $moyenneUE = $totalPoints / $totalCredits;
            $estReprise = $moyenneUE < 10; // true si moyenne < 10
            
            // Mettre à jour ou créer l'enregistrement UEValidation
            UEValidation::updateOrCreate(
                [
                    'idUE' => $ueId,
                    'idInscription' => $inscriptionId
                ],
                [
                    'moyenne' => round($moyenneUE, 2),
                    'est_reprise' => $estReprise,
                    'updated_at' => now()
                ]
            );
        } else {
            // Si pas toutes les notes, supprimer l'enregistrement existant
            UEValidation::where('idUE', $ueId)
                ->where('idInscription', $inscriptionId)
                ->delete();
        }

    } catch (\Exception $e) {
        Log::error("Erreur lors de la mise à jour UEValidation pour inscription {$inscriptionId}, UE {$ueId}: " . $e->getMessage());
    }
}*/
/**
 * Mettre à jour la validation d'une UE pour un étudiant
 */

        

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $note = Ecue_Inscription::with(['etudiant', 'ecue', 'inscription'])->findOrFail($id);
        return view('note.show', compact('note'));
    }

    public function edit(string $id)
    {
        $note = Ecue_Inscription::with(['etudiant', 'ecue'])->findOrFail($id);
        $formations = Formation::all();
        $ecues = ECUE::all();
        
        return view('note.edit', compact('note', 'formations', 'ecues'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $note = Ecue_Inscription::findOrFail($id);
    
        // Validation des données
        $request->validate([
            'idECUE' => 'required|exists:e_c_u_e_s,id',
            'idEtudiant' => 'required|exists:etudiants,id',
            'note1_controle_continu' => 'nullable|numeric|min:0|max:20',
            'note2_controle_continu' => 'nullable|numeric|min:0|max:20',
            'note_examen_terminal' => 'nullable|numeric|min:0|max:20',
            'note_rattrapage' => 'nullable|numeric|min:0|max:20',
            'date_evaluation' => 'nullable|date'
        ]);
    
        // Calcul de la moyenne
        $moyenne = null;
        $noteExamen = $request->note_examen_terminal;
        $noteCC1 = $request->note1_controle_continu;
        $noteCC2 = $request->note2_controle_continu;

        if (!is_null($noteExamen)) {
            if (!is_null($noteCC1)) {
                $moyenneCC = (float)$noteCC1;
                if (!is_null($noteCC2)) {
                    $moyenneCC = ((float)$noteCC1 + (float)$noteCC2) / 2;
                }
                $moyenne = ($moyenneCC * 0.4) + ((float)$noteExamen * 0.6);
            } else {
                $moyenne = (float)$noteExamen;
            }
            $moyenne = round($moyenne, 2);
        }
    
        // Mise à jour
        $note->update([
            'idECUE' => $request->idECUE,
            'idEtudiant' => $request->idEtudiant,
            'note1_controle_continu' => $noteCC1,
            'note2_controle_continu' => $noteCC2,
            'note_examen_terminal' => $noteExamen,
            'note_rattrapage' => $request->note_rattrapage,
            'moyenne' => $moyenne,
            'date_evaluation' => $request->date_evaluation,
        ]);
    
        return redirect()->route('notes.index')->with('success', 'Note mise à jour avec succès.');
    }

    /**
     * Supprimer une note spécifique.
     */
    public function destroy(string $id)
    {
        $note = Ecue_Inscription::findOrFail($id);
        $note->delete();

        return redirect()->route('notes.index')->with('success', 'Note supprimée avec succès.');
    }

    // Afficher le formulaire de rattrapage
    public function showRattrapageForm(Request $request)
    {
        try {
            $inscriptions = collect();

            // Récupérer les paramètres de filtre
            $idFormation = $request->get('idFormation');
            $anneeInscription = $request->get('annee_academique');
            $idECUE = $request->get('idEcue');
    
            // Construire la requête pour les étudiants éligibles au rattrapage
            $query = Ecue_Inscription::with([
                'inscription.etudiant',
                'inscription.formation',
                'ecue.ues' // CORRECTION : Relation correcte
            ])
            ->where('moyenne', '<', 10)
            ->whereNotNull('moyenne');
    
            // Appliquer les filtres
            if ($idFormation) {
                $query->whereHas('inscription', function($q) use ($idFormation) {
                    $q->where('idFormation', $idFormation);
                });
            }
    
            if ($anneeInscription) {
                $query->whereHas('inscription', function($q) use ($anneeInscription) {
                    $q->where('année_scolaire', $anneeInscription);
                });
            }
    
            if ($idECUE) {
                $query->where('idECUE', $idECUE);
            }
    
            $eligibles = $query->orderBy('moyenne', 'asc')->get();
    
            // Récupérer les données pour les filtres
            $formations = Formation::orderBy('désignation')->get();
            //Récupérer les données pour les inscriptions
            $inscriptions = Inscriptions::with('etudiant')
                ->where('idFormation', $request->idFormation)
                ->where('année_scolaire', $request->annee_academique)
                ->get();
            // Charger les ECUEs avec leurs UEs
            $ecues = ECUE::with('ues')->orderBy('nom')->get();
            
            $annees = Inscriptions::select('année_scolaire')
                ->distinct()
                ->orderBy('année_scolaire', 'desc')
                ->pluck('année_scolaire')
                ->filter();
    
            return view('note.rattrapage', compact(
                'eligibles', 
                'formations', 
                'ecues', 
                'annees',
                'idFormation',
                'anneeInscription',
                'idECUE'
            ));
    
        } catch (\Exception $e) {
            Log::error('Erreur dans showRattrapageForm: ' . $e->getMessage());
            Log::error('Trace: ' . $e->getTraceAsString());
            return redirect()->route('notes.index')
                ->with('error', 'Erreur lors du chargement du formulaire de rattrapage: ' . $e->getMessage());
        }
    }
    
    public function storeRattrapage(Request $request)
    {
        try {
            Log::info('Enregistrement des rattrapages:', $request->all());
            
            // CORRECTION : Nom de variable corrigé
            $data = $request->validate([
                'ecue_etudiant_ids' => 'required|array', // CORRECTION
                'ecue_etudiant_ids.*' => 'integer|exists:ecue_inscription,id', // CORRECTION
                'rattrapage' => 'required|array',
                'rattrapage.*' => 'nullable|numeric|min:0|max:20'
            ]);
    
            $successCount = 0;
            $errors = [];
    
            // CORRECTION : Utiliser le bon nom de variable
            foreach ($data['ecue_etudiant_ids'] as $ecueEtudiantId) { // CORRECTION
                try {
                    $noteRattrapage = $data['rattrapage'][$ecueEtudiantId] ?? null;
                    
                    // Vérifier si la note n'est pas vide
                    if ($noteRattrapage === null || $noteRattrapage === '') {
                        continue;
                    }
    
                    $ecueEtudiant = Ecue_Inscription::find($ecueEtudiantId);
                    if ($ecueEtudiant) {
                        $ecueEtudiant->update([
                            'note_rattrapage' => (float)$noteRattrapage,
                            'date_evaluation' => now()->toDateString()
                        ]);
                        $successCount++;
                        Log::info("Rattrapage enregistré pour ID $ecueEtudiantId: $noteRattrapage");
                    } else {
                        $errors[] = "Enregistrement non trouvé pour ID $ecueEtudiantId";
                    }
    
                } catch (\Exception $e) {
                    $errors[] = "Erreur pour l'enregistrement ID $ecueEtudiantId: " . $e->getMessage();
                    Log::error("Erreur rattrapage ID $ecueEtudiantId: " . $e->getMessage());
                }
            }
    
            // Préparer les paramètres de redirection avec les filtres
            $redirectParams = [];
            if ($request->has('idFormation')) {
                $redirectParams['idFormation'] = $request->idFormation;
            }
            if ($request->has('annee_academique')) {
                $redirectParams['annee_academique'] = $request->annee_academique;
            }
            if ($request->has('idEcue')) {
                $redirectParams['idEcue'] = $request->idEcue;
            }
    
            if (count($errors) > 0) {
                return redirect()->route('notes.rattrapage.form', $redirectParams)
                    ->with('warning', 'Enregistrement partiel : ' . $successCount . ' rattrapage(s) enregistré(s), ' . count($errors) . ' erreur(s)')
                    ->with('errors', $errors);
            }
    
            $message = $successCount > 0 
                ? $successCount . ' note(s) de rattrapage enregistrée(s) avec succès'
                : 'Aucune note de rattrapage à enregistrer';
    
            return redirect()->route('notes.rattrapage.form', $redirectParams)
                ->with('success', $message);
    
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Erreur validation rattrapage: ' . json_encode($e->errors()));
            return redirect()->route('notes.rattrapage.form')
                ->with('error', 'Erreur de validation des données');
        } catch (\Exception $e) {
            Log::error('Erreur générale storeRattrapage: ' . $e->getMessage());
            return redirect()->route('notes.rattrapage.form')
                ->with('error', 'Erreur lors de l\'enregistrement des rattrapages: ' . $e->getMessage());
        }
    }
/*
    public function affichageParSemestre(Request $request)
{
    // Récupération des données pour les filtres
    $semestres = UE::select('semestre')->distinct()->orderBy('semestre')->pluck('semestre')->filter();
    $annees = Inscriptions::select('année_scolaire')->distinct()
                      ->orderBy('année_scolaire', 'desc')
                      ->pluck('année_scolaire')->filter();
    
    $formations = Formation::orderBy('désignation')->get();
    
    $semestreSelectionne = $request->semestre;
    
    // Récupérer les UE du semestre sélectionné avec leurs ECUEs
    $ues = UE::with(['ecues', 'formation'])
            ->when($semestreSelectionne, function($query) use ($semestreSelectionne) {
                return $query->where('semestre', $semestreSelectionne);
            })
            ->when($request->idFormation, function($query) use ($request) {
                return $query->where('idFormation', $request->idFormation);
            })
            ->get();

    // CORRECTION : Charger les bonnes relations
    $query = Ecue_Inscription::with([
        'inscription.etudiant', // Charger l'étudiant via l'inscription
        'ecue.ue' // Charger les UEs de l'ECUE
    ])
    ->whereHas('ecue.ue', function($q) use ($request) {
        if ($request->has('semestre') && $request->semestre != '') {
            $q->where('semestre', $request->semestre);
        }
        if ($request->has('idFormation') && $request->idFormation != '') {
            $q->where('idFormation', $request->idFormation);
        }
    });

    if ($request->has('annee_academique') && $request->annee_academique != '') {
        $query->whereHas('inscription', function($q) use ($request) {
            $q->where('année_scolaire', $request->annee_academique);
        });
    }

    $notesParEtudiant = $query->get()->groupBy(function($note) {
        // CORRECTION : Grouper par idEtudiant via l'inscription
        return $note->inscription->idEtudiant;
    });
    
    // Structurer les données des étudiants
    $donneesEtudiants = [];
    
    foreach ($notesParEtudiant as $idEtudiant => $notes) {
        // CORRECTION : Récupérer l'étudiant via l'inscription
        $etudiant = $notes->first()->inscription->etudiant;
        
        if (!$etudiant) {
            continue; // Skip si l'étudiant n'est pas trouvé
        }
        
        $donneesEtudiant = [
            'id_etudiant' => $etudiant->id,
            'matricule' => $etudiant->matricule,
            'nom' => $etudiant->nom,
            'prenom' => $etudiant->prénom,
            'ues' => [],
            'ue_validees' => 0,
            'moyenne_semestre' => 0,
            'ue_validees_avec_rattrapage' => 0,
            'total_credits' => 0,
        ];

        $totalMoyennesUE = 0;
        $nombreUEAvecNotes = 0;
        $totalCredits = 0;

        foreach ($ues as $ue) {
            $moyenneUE = 0;
            $nombreECUEAvecNotes = 0;
            $totalNotesECUE = 0;
            $ecuesData = [];
            $ueAvecRattrapage = false;
            $ueEstValidee = false;

            foreach ($ue->ecues as $ecue) {
                // CORRECTION : Trouver la note pour cet ECUE
                $note = $notes->firstWhere('idECUE', $ecue->id);
                
                // Logique de calcul avec rattrapage
                $moyenneECUE = $this->calculerMoyenneAvecRattrapage($note);
                $ecueAvecRattrapage = $note && $note->note_rattrapage !== null;
                
                if ($ecueAvecRattrapage) {
                    $ueAvecRattrapage = true;
                }

                $ecuesData[] = [
                    'id' => $ecue->id,
                    'nom' => $ecue->nom,
                    'référence' => $ecue->référence,
                    'moyenne' => $moyenneECUE,
                    'moyenne_initial' => $note ? $note->moyenne : null,
                    'note_rattrapage' => $note ? $note->note_rattrapage : null,
                    'avec_rattrapage' => $ecueAvecRattrapage,
                    'est_valide' => $moyenneECUE !== null && $moyenneECUE >= 10
                ];

                if ($moyenneECUE !== null) {
                    $totalNotesECUE += $moyenneECUE;
                    $nombreECUEAvecNotes++;
                }
            }

            // Calculer la moyenne de l'UE seulement si des notes existent
            $moyenneUE = $nombreECUEAvecNotes > 0 ? $totalNotesECUE / $nombreECUEAvecNotes : null;
            
            // Vérifier si l'UE est validée
            $estValidee = $moyenneUE !== null && $moyenneUE >= 10;
            $estValideeAvecRattrapage = $estValidee && $ueAvecRattrapage;

            $donneesEtudiant['ues'][] = [
                'id' => $ue->id,
                'nom' => $ue->nom,
                'crédits' => $ue->crédits,
                'ecues' => $ecuesData,
                'moyenne_ue' => $moyenneUE,
                'est_validee' => $estValidee,
                'avec_rattrapage' => $ueAvecRattrapage,
                'est_validee_avec_rattrapage' => $estValideeAvecRattrapage
            ];

            if ($estValidee) {
                $donneesEtudiant['ue_validees']++;
                $donneesEtudiant['total_credits'] += $ue->crédits;
                
                if ($estValideeAvecRattrapage) {
                    $donneesEtudiant['ue_validees_avec_rattrapage']++;
                }
            }

            if ($moyenneUE !== null) {
                $totalMoyennesUE += $moyenneUE;
                $nombreUEAvecNotes++;
            }
        }

        // Calculer la moyenne du semestre
        $donneesEtudiant['moyenne_semestre'] = $nombreUEAvecNotes > 0 ? $totalMoyennesUE / $nombreUEAvecNotes : null;
        $donneesEtudiants[] = $donneesEtudiant;
    }

    // Trier les étudiants par nom
    usort($donneesEtudiants, function($a, $b) {
        return strcmp($a['nom'], $b['nom']);
    });

    return view('note.liste', compact(
        'donneesEtudiants', 
        'ues', 
        'annees', 
        'formations', 
        'semestres',
        'semestreSelectionne'
    ));
}
    private function calculerMoyenneAvecRattrapage($note)
    {
        if (!$note) {
            return null;
        }

        // Si pas de note de rattrapage, retourner la moyenne normale
        if ($note->note_rattrapage === null) {
            return $note->moyenne;
        }

        // Si moyenne initiale >= 10, on garde la moyenne initiale
        if ($note->moyenne >= 10) {
            return $note->moyenne;
        }

        // Si moyenne initiale < 10, on utilise la note de rattrapage
        return $note->note_rattrapage;
    }*/
/** */
public function releveNotes(Request $request)
{
    // Récupérer les données pour les filtres
    $formations = Formation::all();
    $annees = Inscriptions::distinct()->pluck('année_scolaire')->sortDesc();
    $semestres = UE::distinct()->pluck('semestre')->sort();

    // Initialiser les variables
    $formation = null;
    $ues = collect();
    $inscriptions = collect();
    $releveParEtudiant = [];

    // Appliquer les filtres si présents
    if ($request->has(['idFormation', 'annee_academique', 'semestre'])) {
        $request->validate([
            'idFormation' => 'required|exists:formations,id',
            'annee_academique' => 'required|string',
            'semestre' => 'required|integer'
        ]);

        try {
            $formation = Formation::findOrFail($request->idFormation);
            $anneeAcademique = $request->annee_academique;
            $semestre = $request->semestre;

            // Récupérer les UE du semestre avec leurs ECUEs
            $ues = UE::where('idFormation', $request->idFormation)
                    ->where('semestre', $request->semestre)
                    ->with(['ecues' => function($query) {
                        $query->orderBy('référence');
                    }])
                    ->orderBy('nom')
                    ->get();

            // Récupérer les inscriptions
            $inscriptions = Inscriptions::with('etudiant')
                ->where('idFormation', $request->idFormation)
                ->where('année_scolaire', $request->annee_academique)
                ->get();

            // Récupérer toutes les notes
            $ecueIds = $ues->flatMap(function($ue) {
                return $ue->ecues->pluck('id');
            })->unique();

            if ($ecueIds->isNotEmpty()) {
                $notes = Ecue_Inscription::with('ecue')
                    ->whereIn('idInscription', $inscriptions->pluck('id'))
                    ->whereIn('idECUE', $ecueIds)
                    ->get()
                    ->groupBy('idInscription');

                // Pré-calculer toutes les données pour chaque étudiant
                foreach ($inscriptions as $inscription) {
                    $notesEtudiant = $notes->get($inscription->id, []);
                    // CORRECTION : Passez l'ID de l'inscription en 3ème paramètre
                    $releveParEtudiant[$inscription->id] = $this->calculerReleveEtudiant($ues, $notesEtudiant, $inscription->id);
                }
            }

        } catch (\Exception $e) {
            return redirect()->route('notes.semestre')
                ->with('error', 'Erreur lors du chargement des données: ' . $e->getMessage());
        }
    }

    return view('note.liste', compact(
        'formations',
        'annees',
        'semestres',
        'formation',
        'ues',
        'inscriptions',
        'releveParEtudiant'
    ));
}
//pdf semestre
public function semestreExportPdf(Request $request)
{
    $request->validate([
        'idFormation' => 'required|exists:formations,id',
        'annee_academique' => 'required|string',
        'semestre' => 'required|integer|min:1|max:10'
    ]);

    try {
        $formation = Formation::findOrFail($request->idFormation);
        
        // Récupérer les UE avec leurs ECUEs
        $ues = UE::where('idFormation', $request->idFormation)
            ->where('semestre', $request->semestre)
            ->with(['ecues' => function ($query) {
                $query->orderBy('référence');
            }])
            ->orderBy('nom')
            ->get();

        if ($ues->isEmpty()) {
            return back()->with('error', 'Aucune UE trouvée pour ce semestre.');
        }

        // Récupérer les inscriptions
        $inscriptions = Inscriptions::with('etudiant')
            ->where('idFormation', $request->idFormation)
            ->where('année_scolaire', $request->annee_academique)
            ->get();

        if ($inscriptions->isEmpty()) {
            return back()->with('error', 'Aucune inscription trouvée.');
        }

        // Récupérer tous les IDs d'ECUE
        $ecueIds = $ues->flatMap(function ($ue) {
            return $ue->ecues->pluck('id');
        })->unique();

        // Récupérer toutes les notes
        $notes = Ecue_Inscription::whereIn('idInscription', $inscriptions->pluck('id'))
            ->whereIn('idECUE', $ecueIds)
            ->get()
            ->groupBy('idInscription');

        $etudiants = [];

        foreach ($inscriptions as $inscription) {
            $notesEtudiant = $notes->get($inscription->id, collect());
            $uesData = [];
            $uesValideesCount = 0;
            
            foreach ($ues as $ue) {
                $somme = 0;
                $coeff = 0;
                $ecuesData = [];

                foreach ($ue->ecues as $ecue) {
                    $note = $notesEtudiant->firstWhere('idECUE', $ecue->id);
                    
                    // Utiliser l'accesseur moyenneFinale
                    $moyenne = $note ? $note->moyenneFinale : null;
                    
                    // Récupérer les crédits depuis la table pivot
                    $credit = $ecue->pivot->crédits_ecue ?? 1;

                    if ($moyenne !== null) {
                        $somme += $moyenne * $credit;
                        $coeff += $credit;
                    }

                    $ecuesData[] = [
                        'nom' => $ecue->nom,
                        'reference' => $ecue->référence,
                        'moyenne' => $moyenne,
                        'valide' => $note ? $note->estValide : false,
                        'credit' => $credit
                    ];
                }

                // Calcul de la moyenne UE
                $moyUE = $coeff > 0 ? $somme / $coeff : null;
                
                // Vérifier si l'UE est validée
                $ueValidee = $moyUE !== null && $moyUE >= 10;
                if ($ueValidee) {
                    $uesValideesCount++;
                }

                $uesData[] = [
                    'id' => $ue->id,
                    'nom' => $ue->nom,
                    'credits' => $ue->crédits,
                    'moyenne' => $moyUE,
                    'valide' => $ueValidee,
                    'ecues' => $ecuesData
                ];
            }

            // Calcul de la moyenne du semestre
            $totalPoints = 0;
            $totalCreditsSemestre = 0;
            
            foreach ($uesData as $ue) {
                if ($ue['moyenne'] !== null) {
                    $totalPoints += $ue['moyenne'] * $ue['credits'];
                    $totalCreditsSemestre += $ue['credits'];
                }
            }
            
            $moySem = $totalCreditsSemestre > 0 ? $totalPoints / $totalCreditsSemestre : null;

            $etudiants[] = [
                'id' => $inscription->id,
                'matricule' => $inscription->etudiant->matricule,
                'nom' => strtoupper($inscription->etudiant->nom),
                'prenom' => $inscription->etudiant->prénom,
                'ues' => $uesData,
                'ues_validees_count' => $uesValideesCount,
                'moyenne_semestre' => $moySem !== null ? round($moySem, 2) : null,
                'credits_valides' => $this->calculerCreditsValides($uesData),
                'credits_semestre' => $totalCreditsSemestre
            ];
        }

        // Préparer les données pour le PDF
        $data = [
            'etudiants' => $etudiants,
            'ues' => $ues,
            'filters' => [
                'formation' => $formation->désignation ?? $formation->nom,
                'annee' => $request->annee_academique,
                'semestre' => $request->semestre,
                'date_generation' => now()->format('d/m/Y H:i')
            ]
        ];

        // Générer le PDF
        $pdf = PDF::loadView('note.pdfsemestre', $data)
            ->setPaper('A4', 'landscape')
            ->setOptions([
                'defaultFont' => 'dejavu sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true
            ]);

        $filename = 'releve_semestre_' . 
                   str_replace([' ', '/', '\\'], '_', $formation->désignation ?? $formation->nom) . 
                   '_S' . $request->semestre . 
                   '_' . now()->format('Y-m-d') . 
                   '.pdf';

        return $pdf->download($filename);

    } catch (\Exception $e) {
        Log::error('Erreur génération PDF: ' . $e->getMessage());
        Log::error($e->getTraceAsString());
        
        return back()->with('error', 'Erreur lors de la génération du PDF: ' . $e->getMessage());
    }
}

private function calculerCreditsValides($uesData)
{
    $totalCredits = 0;
    
    foreach ($uesData as $ue) {
        if ($ue['valide']) {
            $totalCredits += $ue['credits'];
        }
    }
    
    return $totalCredits;
}

/**
 * Calculer la moyenne générale du semestre
 */



// Ajouter cette méthode si elle n'existe pas


// Méthode pour calculer le relevé complet d'un étudiant
private function calculerReleveEtudiant($ues, $notesEtudiant, $inscriptionId)
{
    $releve = [
        'notes_ecues' => [],
        'moyennes_ue' => [],
        'ues_validees' => 0,
        'moyenne_semestre' => null,
        'total_credits' => 0
    ];

    $totalCreditsSemestre = 0;
    $totalPointsSemestre = 0;

    foreach ($ues as $ue) {
        $totalPointsUE = 0;
        $totalCreditsUE = 0;
        $hasNotes = false;

        foreach ($ue->ecues as $ecue) {
            // Trouver la note de cet ECUE
            $note = collect($notesEtudiant)->firstWhere('idECUE', $ecue->id);
            $moyenneECUE = null;
            $aRattrapage = false;
            
            if ($note) {
                $moyenneECUE = $this->calculerMoyenneAvecRattrapage($note);
                $aRattrapage = $note->note_rattrapage !== null;
            }
            
            $creditsECUE = $ecue->pivot->crédits_ecue ?? 1;
            
            // Stocker la note de l'ECUE
            $releve['notes_ecues'][$ue->id][$ecue->id] = [
                'moyenne' => $moyenneECUE,
                'a_rattrapage' => $aRattrapage
            ];

            if ($moyenneECUE !== null) {
                $totalPointsUE += $moyenneECUE * $creditsECUE;
                $totalCreditsUE += $creditsECUE;
                $hasNotes = true;
            }
        }

        // Calculer la moyenne de l'UE
        $moyenneUE = $hasNotes && $totalCreditsUE > 0 ? $totalPointsUE / $totalCreditsUE : null;
        $releve['moyennes_ue'][$ue->id] = $moyenneUE;

        // Vérifier si l'UE est validée
        if ($moyenneUE !== null && $moyenneUE >= 10) {
            $releve['ues_validees']++;
            $totalCreditsSemestre += $ue->crédits;
            $totalPointsSemestre += $moyenneUE * $ue->crédits;
        }
    }

    // Calculer la moyenne du semestre
    if ($totalCreditsSemestre > 0) {
        $releve['moyenne_semestre'] = $totalPointsSemestre / $totalCreditsSemestre;
        $releve['total_credits'] = $totalCreditsSemestre;
    }

    return $releve;
}// Votre méthode existante
private function calculerMoyenneAvecRattrapage($note)
{
    if (!$note) {
        return null;
    }

    // Si pas de note de rattrapage, retourner la moyenne normale
    if ($note->note_rattrapage === null) {
        return $note->moyenne;
    }

    // Si moyenne initiale >= 10, on garde la moyenne initiale
    if ($note->moyenne >= 10) {
        return $note->moyenne;
    }

    // Si moyenne initiale < 10, on utilise la note de rattrapage
    return $note->note_rattrapage;
}
/**/ 

   

public function releveEtudiant($idEtudiant, Request $request)
{
    try {
       
        
        // Récupérer l'étudiant avec ses inscriptions
        $etudiant = Etudiant::with([
            'inscription.formation',
        ])->findOrFail($idEtudiant);

        
        // Récupérer les paramètres depuis la requête
        $anneeSelectionne = $request->annee_academique ?? $request->input('annee_academique');
        $semestreSelectionne = $request->semestre ?? $request->input('semestre');
             

      
        // Récupérer l'inscription active (filtrée par année si spécifiée)
        $inscription = $etudiant->inscription()
    ->where('année_scolaire', $anneeSelectionne)->first()
    ;
        
        
        if (!$inscription) {
            Log::warning('Aucune inscription trouvée pour l\'étudiant ID: ' . $idEtudiant);
            return redirect()->back()->with('error', 'Aucune inscription trouvée pour cet étudiant.');
        }

       
        // Récupérer les UE de la formation pour le semestre
        $ues = UE::with(['ecues' => function($query) {
                $query->orderBy('référence');
            }])
            ->where('idFormation', $inscription->idFormation)
            ->when($semestreSelectionne, function($query) use ($semestreSelectionne) {
                return $query->where('semestre', $semestreSelectionne);
            })
            ->orderBy('semestre')
            ->orderBy('nom')
            ->get();

        Log::info('Nombre d\'UE trouvées: ' . $ues->count());
        
        // Récupérer toutes les notes de l'étudiant pour cette inscription
        $notes = Ecue_Inscription::where('idInscription', $inscription->id)
                    ->with('ecue')
                    ->get();

        Log::info('Nombre total de notes trouvées: ' . $notes->count());
        
        // Debug: afficher toutes les notes
        if ($notes->isEmpty()) {
            Log::warning('AUCUNE NOTE TROUVÉE pour l\'inscription ID: ' . $inscription->id);
            
            // Vérifier s'il y a des notes dans une autre inscription
            $autresNotes = Ecue_Inscription::whereHas('inscription', function($query) use ($etudiant) {
                $query->where('idEtudiant', $etudiant->id);
            })->get();
            
            Log::info('Notes sur toutes les inscriptions: ' . $autresNotes->count());
            foreach ($autresNotes as $note) {
                Log::info('Note dans inscription ' . $note->idInscription . 
                          ' - ECUE: ' . $note->idECUE . 
                          ', CC1: ' . $note->note1_controle_continu . 
                          ', Examen: ' . $note->note_examen_terminal);
            }
        } else {
            foreach ($notes as $note) {
                Log::info('Note trouvée - ECUE ID: ' . $note->idECUE . 
                          ', CC1: ' . $note->note1_controle_continu . 
                          ', CC2: ' . $note->note2_controle_continu . 
                          ', Examen: ' . $note->note_examen_terminal . 
                          ', Moyenne: ' . $note->moyenne . 
                          ', Rattrapage: ' . $note->note_rattrapage);
            }
        }
        
        $notes = $notes->keyBy('idECUE');

        // Structurer les données
        $uesAvecNotes = [];
        $totalCreditsObtenus = 0;
        $totalPointsSemestre = 0;
        $nombreUEValidees = 0;

        foreach ($ues as $ue) {
            Log::info('Traitement UE: ' . $ue->nom . ' (ID: ' . $ue->id . ')');
            
            $totalPointsUE = 0;
            $totalCreditsUE = 0;
            $ecuesData = [];
            $hasNotes = false;

            foreach ($ue->ecues as $ecue) {
                Log::info('  ECUE: ' . $ecue->nom . ' (ID: ' . $ecue->id . ')');
                
                // Récupérer la note avec rattrapage
                $note = $notes->get($ecue->id);
                
                if ($note) {
                    Log::info('    Note trouvée:');
                    Log::info('    - CC1: ' . $note->note1_controle_continu);
                    Log::info('    - CC2: ' . $note->note2_controle_continu);
                    Log::info('    - Examen: ' . $note->note_examen_terminal);
                    Log::info('    - Moyenne: ' . $note->moyenne);
                    Log::info('    - Rattrapage: ' . $note->note_rattrapage);
                    Log::info('    - Est reprise: ' . $note->est_reprise);
                    Log::info('    - Note reprise: ' . $note->note_reprise);
                } else {
                    Log::info('    Aucune note trouvée pour cet ECUE');
                }
                
                // Calculer la moyenne avec rattrapage
                $moyenneECUE = null;
                $aRattrapage = false;
                
                if ($note) {
                    $moyenneECUE = $this->calculerMoyenneAvecRattrapage($note);
                    $aRattrapage = $note->note_rattrapage !== null;
                    
                    Log::info('    Moyenne calculée: ' . $moyenneECUE);
                }
                
                $creditsECUE = $ecue->pivot->crédits_ecue ?? 1;

                $ecuesData[] = [
                    'id' => $ecue->id,
                    'nom' => $ecue->nom,
                    'reference' => $ecue->référence,
                    'moyenne' => $moyenneECUE,
                    'credits' => $creditsECUE,
                    'a_rattrapage' => $aRattrapage,
                    'note_examen' => $note ? $note->note_examen_terminal : null,
                    'note_cc1' => $note ? $note->note1_controle_continu : null,
                    'note_cc2' => $note ? $note->note2_controle_continu : null,
                    'note_rattrapage' => $note ? $note->note_rattrapage : null
                ];

                // Calcul pour la moyenne UE
                if ($moyenneECUE !== null) {
                    $totalPointsUE += $moyenneECUE * $creditsECUE;
                    $totalCreditsUE += $creditsECUE;
                    $hasNotes = true;
                }
            }

            // Calculer la moyenne de l'UE
            $moyenneUE = $hasNotes && $totalCreditsUE > 0 ? $totalPointsUE / $totalCreditsUE : null;
            
            Log::info('  Moyenne UE calculée: ' . $moyenneUE);
            
            // Vérifier si l'UE est validée
            $estValidee = $moyenneUE !== null && $moyenneUE >= 10;
            
            if ($estValidee) {
                $totalCreditsObtenus += $ue->crédits;
                $totalPointsSemestre += $moyenneUE * $ue->crédits;
                $nombreUEValidees++;
            }

            $uesAvecNotes[] = [
                'id' => $ue->id,
                'nom' => $ue->nom,
                'semestre' => $ue->semestre,
                'ecues' => $ecuesData,
                'moyenne_ue' => $moyenneUE,
                'credits' => $ue->crédits,
                'est_validee' => $estValidee,
                'type_ue' => $ue->typeUE
            ];
        }

        // Calculer la moyenne générale du semestre (pondérée par les crédits)
        $moyenneGenerale = $totalCreditsObtenus > 0 ? $totalPointsSemestre / $totalCreditsObtenus : null;

        $bilanSemestre = [
            'nombre_ue_validees' => $nombreUEValidees,
            'total_ue' => $ues->count(),
            'credits_obtenus' => $totalCreditsObtenus,
            'total_credits' => $ues->sum('crédits'),
            'moyenne_generale' => $moyenneGenerale,
            'taux_reussite' => $ues->count() > 0 ? round(($nombreUEValidees / $ues->count()) * 100, 2) : 0
        ];

        // Log des résultats finaux
        Log::info('=== RÉSULTATS FINAUX ===');
        Log::info('Nombre d\'UEs: ' . count($uesAvecNotes));
        Log::info('UEs avec notes: ' . json_encode($uesAvecNotes, JSON_PRETTY_PRINT));
        Log::info('Bilan: ' . json_encode($bilanSemestre, JSON_PRETTY_PRINT));
        
        return view('note.releve_note', [
            'etudiant' => $etudiant,
            'inscription' => $inscription,
            'ues' => $uesAvecNotes,
            'bilan' => $bilanSemestre,
            'semestre' => $semestreSelectionne,
            'annee_academique' => $inscription->année_scolaire,
            'formation' => $inscription->formation,
            'date_edition' => now()->format('d/m/Y à H:i')
        ]);
        
    } catch (\Exception $e) {
        Log::error('Erreur dans releveEtudiant: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return redirect()->back()
            ->with('error', 'Erreur lors de la génération du relevé : ' . $e->getMessage());
    }
}

public function releveEtudiantPdf($idEtudiant, Request $request)
{
    try {
        // Récupérer l'étudiant avec ses inscriptions
        set_time_limit(120);
        ini_set('memory_limit', '256M');
        
        $etudiant = Etudiant::with([
            'inscription.formation',
        ])->findOrFail($idEtudiant);

        // Récupérer les paramètres depuis la requête
        $semestreSelectionne = $request->semestre;
        $anneeSelectionnee = $request->annee_academique ?? $request->input('annee_academique');
        
        Log::info('Paramètres PDF étudiant reçus:', [
            'etudiant_id' => $idEtudiant,
            'semestre' => $semestreSelectionne,
            'annee_academique' => $anneeSelectionnee
        ]);

        // Récupérer l'inscription filtrée par l'année académique
        $inscription = $etudiant->inscription()
            ->where('année_scolaire', $anneeSelectionnee)
            ->with('formation')
            ->first();

        if (!$inscription) {
            Log::warning('Aucune inscription trouvée pour l\'année', [
                'etudiant_id' => $idEtudiant,
                'annee_cherchee' => $anneeSelectionnee,
                'inscriptions_disponibles' => $etudiant->inscription->pluck('année_scolaire')
            ]);
            
            // Si aucune inscription pour cette année, prendre la dernière
            $inscription = $etudiant->inscription()
                ->orderBy('année_scolaire', 'desc')
                ->with('formation')
                ->first();
            
            if (!$inscription) {
                return redirect()->back()->with('error', 'Aucune inscription trouvée pour cet étudiant.');
            }
            
            Log::warning('Utilisation de la dernière inscription disponible', [
                'annee_utilisee' => $inscription->année_scolaire
            ]);
        }

        Log::info('Inscription utilisée:', [
            'id' => $inscription->id,
            'annee' => $inscription->année_scolaire,
            'formation' => $inscription->formation->nom
        ]);

        // Récupérer les UE de la formation pour le semestre
        $ues = UE::with(['ecues' => function($query) {
                $query->orderBy('référence');
            }])
            ->where('idFormation', $inscription->idFormation)
            ->when($semestreSelectionne, function($query) use ($semestreSelectionne) {
                return $query->where('semestre', $semestreSelectionne);
            })
            ->orderBy('semestre')
            ->orderBy('nom')
            ->get();

        // Récupérer toutes les notes de l'étudiant pour cette inscription
        $notes = Ecue_Inscription::where('idInscription', $inscription->id)
                    ->with('ecue')
                    ->get()
                    ->keyBy('idECUE');

        // Structurer les données
        $uesAvecNotes = [];
        $totalCreditsObtenus = 0;
        $totalPointsSemestre = 0;
        $nombreUEValidees = 0;

        foreach ($ues as $ue) {
            $totalPointsUE = 0;
            $totalCreditsUE = 0;
            $ecuesData = [];
            $hasNotes = false;

            foreach ($ue->ecues as $ecue) {
                $note = $notes->get($ecue->id);
                
                // Utiliser l'accesseur moyenneFinale du modèle Ecue_Inscription
                $moyenneECUE = $note ? $note->moyenneFinale : null;
                
                // Récupérer les crédits depuis la table pivot
                $creditsECUE = $ecue->pivot->crédits_ecue ?? 1;
                $aRattrapage = $note && $note->note_rattrapage !== null;

                $ecuesData[] = [
                    'id' => $ecue->id,
                    'nom' => $ecue->nom,
                    'reference' => $ecue->référence,
                    'moyenne' => $moyenneECUE,
                    'credits' => $creditsECUE,
                    'a_rattrapage' => $aRattrapage,
                    'note_examen' => $note ? $note->note_examen_terminal : null,
                    'note_cc1' => $note ? $note->note1_controle_continu : null,
                    'note_cc2' => $note ? $note->note2_controle_continu : null,
                    'note_rattrapage' => $note ? $note->note_rattrapage : null,
                    'note_reprise' => $note ? $note->note_reprise : null,
                    'est_reprise' => $note ? $note->est_reprise : false
                ];

                if ($moyenneECUE !== null) {
                    $totalPointsUE += $moyenneECUE * $creditsECUE;
                    $totalCreditsUE += $creditsECUE;
                    $hasNotes = true;
                }
            }

            $moyenneUE = $hasNotes && $totalCreditsUE > 0 ? $totalPointsUE / $totalCreditsUE : null;
            $estValidee = $moyenneUE !== null && $moyenneUE >= 10;
            
            if ($estValidee) {
                $totalCreditsObtenus += $ue->crédits;
                $totalPointsSemestre += $moyenneUE * $ue->crédits;
                $nombreUEValidees++;
            }

            $uesAvecNotes[] = [
                'id' => $ue->id,
                'nom' => $ue->nom,
                'reference' => $ue->reference ?? 'UE' . $ue->id,
                'semestre' => $ue->semestre,
                'ecues' => $ecuesData,
                'moyenne_ue' => $moyenneUE,
                'credits' => $ue->crédits,
                'est_validee' => $estValidee,
                'type_ue' => $ue->typeUE
            ];
        }

        // Calculer la moyenne générale du semestre (pondérée par les crédits)
        $moyenneGenerale = $totalCreditsObtenus > 0 ? $totalPointsSemestre / $totalCreditsObtenus : null;

        $bilanSemestre = [
            'nombre_ue_validees' => $nombreUEValidees,
            'total_ue' => $ues->count(),
            'credits_obtenus' => $totalCreditsObtenus,
            'total_credits' => $ues->sum('crédits'),
            'moyenne_generale' => $moyenneGenerale,
            'taux_reussite' => $ues->count() > 0 ? round(($nombreUEValidees / $ues->count()) * 100, 2) : 0
        ];

        // Préparer les données pour le PDF
        $data = [
            'etudiant' => $etudiant,
            'inscription' => $inscription,
            'ues' => $uesAvecNotes,
            'bilan' => $bilanSemestre,
            'semestre' => $semestreSelectionne,
            'annee_academique' => $inscription->année_scolaire,
            'formation' => $inscription->formation,
            'date_edition' => now()->format('d/m/Y à H:i')
        ];

        // Générer le PDF
        $pdf = PDF::loadView('note.releve_pdf', $data)
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'defaultFont' => 'dejavu sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true
            ]);
        
        // Nettoyer le matricule pour éviter les caractères interdits dans le nom de fichier (/ et \)
        $safeMatricule = str_replace(['/', '\\'], '-', $etudiant->matricule);
        
        // Construire le nom de fichier avec le matricule nettoyé
        $filename = 'releve_notes_' . $safeMatricule . 
                   '_S' . ($semestreSelectionne ?? 'all') . 
                   '_' . $inscription->année_scolaire . 
                   '.pdf';

        Log::info('PDF généré avec succès pour l\'étudiant', [
            'etudiant' => $etudiant->matricule,
            'annee' => $inscription->année_scolaire,
            'filename' => $filename
        ]);

        return $pdf->download($filename);

    } catch (\Exception $e) {
        Log::error('Erreur dans releveEtudiantPdf: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return redirect()->back()
            ->with('error', 'Erreur lors de la génération du PDF : ' . $e->getMessage());
    }
}


    
    // Méthode pour calculer la moyenne avec rattrapage
   
    public function releveNotesAnnuel(Request $request)
    {
        // Récupérer toutes les formations et années
        $formations = Formation::all();
        $annees = Inscriptions::distinct()->pluck('année_scolaire')->sortDesc();
    
        // Initialiser les variables
        $formation = null;
        $uesSemestre1 = collect();
        $uesSemestre2 = collect();
        $inscriptions = collect();
        $releveParEtudiant = [];
        $semestre1 = null;
        $semestre2 = null;
    
        // Appliquer les filtres si présents
        if ($request->has(['idFormation', 'annee_academique'])) {
            $request->validate([
                'idFormation' => 'required|exists:formations,id',
                'annee_academique' => 'required|string'
            ]);
    
            $formation = Formation::findOrFail($request->idFormation);
            $anneeAcademique = $request->annee_academique;
    
            // Récupérer les semestres réels de la formation
            $semestres = UE::where('idFormation', $formation->id)
                ->distinct()
                ->orderBy('semestre')
                ->pluck('semestre');
    
           /* if ($semestres->count() < 2) {
                return back()->with('error', 'Semestres insuffisants pour cette formation.');
            }*/
    
            $semestre1 = $semestres->get(0);
            $semestre2 = $semestres->get(1);
    
            // UE pour chaque semestre
            $uesSemestre1 = UE::where('idFormation', $formation->id)
                ->where('semestre', $semestre1)
                ->with(['ecues' => fn($q) => $q->orderBy('référence')])
                ->orderBy('nom')
                ->get();
    
            $uesSemestre2 = UE::where('idFormation', $formation->id)
                ->where('semestre', $semestre2)
                ->with(['ecues' => fn($q) => $q->orderBy('référence')])
                ->orderBy('nom')
                ->get();
    
            // Récupérer les inscriptions
            $inscriptions = Inscriptions::with('etudiant')
                ->where('idFormation', $formation->id)
                ->where('année_scolaire', $anneeAcademique)
                ->get();
    
            // Récupérer toutes les notes pour les semestres concernés
            $ecueIdsSemestre1 = $uesSemestre1->flatMap(fn($ue) => $ue->ecues->pluck('id'))->unique();
            $ecueIdsSemestre2 = $uesSemestre2->flatMap(fn($ue) => $ue->ecues->pluck('id'))->unique();
            $ecueIds = $ecueIdsSemestre1->merge($ecueIdsSemestre2)->unique();
    
            if ($ecueIds->isNotEmpty()) {
                $notes = Ecue_Inscription::with('ecue')
                    ->whereIn('idInscription', $inscriptions->pluck('id'))
                    ->whereIn('idECUE', $ecueIds)
                    ->get()
                    ->groupBy('idInscription');
    
                // Calculer les relevés pour chaque étudiant
                foreach ($inscriptions as $inscription) {
                    $notesEtudiant = $notes->get($inscription->id, []);
    
                    $releveSemestre1 = $this->calculerReleveEtudiants($uesSemestre1, $notesEtudiant);
                    $releveSemestre2 = $this->calculerReleveEtudiants($uesSemestre2, $notesEtudiant);
    
                    $bilanAnnuel = $this->calculerBilanAnnuel($releveSemestre1, $releveSemestre2);
    
                    $releveParEtudiant[$inscription->id] = [
                        'semestre1' => $releveSemestre1,
                        'semestre2' => $releveSemestre2,
                        'annuel' => $bilanAnnuel
                    ];
                }
            }
        }
    
        return view('note.liste_annuel', compact(
            'formations',
            'annees',
            'formation',
            'uesSemestre1',
            'uesSemestre2',
            'inscriptions',
            'releveParEtudiant',
            'semestre1',
            'semestre2'
        ));
    }
    
    
// Méthode pour calculer le bilan annuel
private function calculerBilanAnnuel($releveSemestre1, $releveSemestre2)
{
    $totalUesValidees = $releveSemestre1['ues_validees'] + $releveSemestre2['ues_validees'];
    $totalUes = $releveSemestre1['total_ues'] + $releveSemestre2['total_ues'];
    
    $totalCreditsObtenus = $releveSemestre1['total_credits'] + $releveSemestre2['total_credits'];
    $totalCredits = ($releveSemestre1['total_credits_possibles'] ?? 0) + ($releveSemestre2['total_credits_possibles'] ?? 0);
    
    // Calcul de la moyenne annuelle pondérée
    $moyenneAnnuelle = null;
    if ($releveSemestre1['total_credits'] > 0 || $releveSemestre2['total_credits'] > 0) {
        $pointsSemestre1 = $releveSemestre1['moyenne_semestre'] * $releveSemestre1['total_credits'] ?? 0;
        $pointsSemestre2 = $releveSemestre2['moyenne_semestre'] * $releveSemestre2['total_credits'] ?? 0;
        $totalPoints = $pointsSemestre1 + $pointsSemestre2;
        $totalCreditsCalcule = $releveSemestre1['total_credits'] + $releveSemestre2['total_credits'];
        
        if ($totalCreditsCalcule > 0) {
            $moyenneAnnuelle = $totalPoints / $totalCreditsCalcule;
        }
    }
    
    $tauxReussite = $totalUes > 0 ? ($totalUesValidees / $totalUes) * 100 : 0;
    
    // Déterminer le statut annuel selon la règle des 70%
    $statutAnnuel = $this->determinerStatutAnnuel($tauxReussite);

    return [
        'moyenne_annuelle' => $moyenneAnnuelle,
        'total_ues_validees' => $totalUesValidees,
        'total_ues' => $totalUes,
        'total_credits_obtenus' => $totalCreditsObtenus,
        'total_credits' => $totalCredits,
        'taux_reussite' => $tauxReussite,
        'statut_annuel' => $statutAnnuel
    ];
}

// Méthode pour déterminer le statut annuel


// Modifier la méthode calculerReleveEtudiant pour inclure le total des crédits possibles
private function calculerReleveEtudiants($ues, $notesEtudiant)
{
    $releve = [
        'notes_ecues' => [],
        'moyennes_ue' => [],
        'ues_validees' => 0,
        'moyenne_semestre' => null,
        'total_credits' => 0,
        'total_credits_possibles' => 0,
        'total_ues' => $ues->count()
    ];

    $totalCreditsSemestre = 0;
    $totalPointsSemestre = 0;
    $totalCreditsPossibles = 0;

    foreach ($ues as $ue) {
        $totalPointsUE = 0;
        $totalCreditsUE = 0;
        $hasNotes = false;
        
        $totalCreditsPossibles += $ue->crédits;

        foreach ($ue->ecues as $ecue) {
            $note = collect($notesEtudiant)->firstWhere('idECUE', $ecue->id);
            $moyenne = $this->calculerMoyenneAvecRattrapage($note);
            $creditsECUE = $ecue->pivot->crédits_ecue ?? 1;

            // Stocker la note de l'ECUE
            $releve['notes_ecues'][$ue->id][$ecue->id] = [
                'moyenne' => $moyenne,
                'a_rattrapage' => $note && $note['note_rattrapage'] !== null
            ];

            if ($moyenne !== null) {
                $totalPointsUE += $moyenne * $creditsECUE;
                $totalCreditsUE += $creditsECUE;
                $hasNotes = true;
            }
        }

        // Calculer la moyenne de l'UE
        $moyenneUE = $hasNotes && $totalCreditsUE > 0 ? $totalPointsUE / $totalCreditsUE : null;
        $releve['moyennes_ue'][$ue->id] = $moyenneUE;

        // Vérifier si l'UE est validée
        if ($moyenneUE !== null && $moyenneUE >= 10) {
            $releve['ues_validees']++;
            $totalCreditsSemestre += $ue->crédits;
            $totalPointsSemestre += $moyenneUE * $ue->crédits;
        }
    }

    // Calculer la moyenne du semestre
    if ($totalCreditsSemestre > 0) {
        $releve['moyenne_semestre'] = $totalPointsSemestre / $totalCreditsSemestre;
        $releve['total_credits'] = $totalCreditsSemestre;
    }
    
    $releve['total_credits_possibles'] = $totalCreditsPossibles;

    return $releve;
}

// Garder votre méthode existante
// Ajouter ces méthodes dans votre contrôleur NoteController
public function annuelExportPdf(Request $request)
{
    $request->validate([
        'idFormation' => 'required|exists:formations,id',
        'annee_academique' => 'required|string'
    ]);

    try {
        $formation = Formation::findOrFail($request->idFormation);
        $anneeAcademique = $request->annee_academique;

        $semestresDisponibles = UE::where('idFormation', $request->idFormation)
            ->select('semestre')->distinct()->orderBy('semestre')->pluck('semestre')->toArray();

        if (empty($semestresDisponibles)) {
            return back()->with('error', 'Aucun semestre trouvé pour cette formation.');
        }

        $uesParSemestre = [];
        foreach ($semestresDisponibles as $semestre) {
            $uesParSemestre[$semestre] = UE::where('idFormation', $request->idFormation)
                ->where('semestre', $semestre)
                ->with(['ecues' => fn($q) => $q->orderBy('référence')])
                ->orderBy('nom')->get();
        }

        $inscriptions = Inscriptions::with('etudiant')
            ->where('idFormation', $request->idFormation)
            ->where('année_scolaire', $anneeAcademique)
            ->get();

        if ($inscriptions->isEmpty()) {
            return back()->with('error', 'Aucune inscription trouvée pour cette année.');
        }

        $ecueIds = collect();
        foreach ($uesParSemestre as $ues) {
            $ecueIds = $ecueIds->merge($ues->flatMap(fn($ue) => $ue->ecues->pluck('id'))->unique());
        }

        $notes = Ecue_Inscription::with('ecue')
            ->whereIn('idInscription', $inscriptions->pluck('id'))
            ->whereIn('idECUE', $ecueIds)
            ->get()
            ->groupBy('idInscription');

        $etudiants = [];
        $colonnesParSemestre = [];

        foreach ($inscriptions as $inscription) {
            $notesEtudiant = $notes->get($inscription->id, []);
            $donneesParSemestre = [];
            $totalUesValidees = $totalUes = $totalCreditsObtenus = $totalCreditsPossibles = $totalPoints = $totalCreditsCalcules = 0;

            foreach ($uesParSemestre as $semestre => $ues) {
                $releveSemestre = $this->calculerReleveEtudiants($ues, $notesEtudiant);
                $donneesParSemestre[$semestre] = $this->preparerDonneesSemestre($ues, $releveSemestre);

                if (!isset($colonnesParSemestre[$semestre])) {
                    $colonnesParSemestre[$semestre] = $this->calculerColonnesSemestre($ues);
                }

                $totalUesValidees += $releveSemestre['ues_validees'] ?? 0;
                $totalUes += $ues->count();
                $totalCreditsObtenus += $releveSemestre['total_credits'] ?? 0;
                $totalCreditsPossibles += $releveSemestre['total_credits_possibles'] ?? 0;
                if ($releveSemestre['moyenne_semestre'] !== null && $releveSemestre['total_credits'] > 0) {
                    $totalPoints += $releveSemestre['moyenne_semestre'] * $releveSemestre['total_credits'];
                    $totalCreditsCalcules += $releveSemestre['total_credits'];
                }
            }

            $moyenneAnnuelle = $totalCreditsCalcules > 0 ? $totalPoints / $totalCreditsCalcules : null;
            $tauxReussite = $totalUes > 0 ? ($totalUesValidees / $totalUes) * 100 : 0;

            $etudiants[] = [
                'id' => $inscription->id,
                'matricule' => $inscription->etudiant->matricule,
                'nom' => strtoupper($inscription->etudiant->nom),
                'prenom' => $inscription->etudiant->prénom,
                'semestres' => $donneesParSemestre,
                'bilan_annuel' => [
                    'moyenne_annuelle' => $moyenneAnnuelle,
                    'total_ues_validees' => $totalUesValidees,
                    'total_ues' => $totalUes,
                    'total_credits_obtenus' => $totalCreditsObtenus,
                    'total_credits_possibles' => $totalCreditsPossibles,
                    'taux_reussite' => $tauxReussite,
                    'statut_annuel' => $this->determinerStatutAnnuel($tauxReussite)
                ]
            ];
        }

        $data = [
            'etudiants' => $etudiants,
            'formation' => $formation,
            'semestres' => $semestresDisponibles,
            'ues_par_semestre' => $uesParSemestre,
            'colonnes_par_semestre' => $colonnesParSemestre,
            'filters' => [
                'formation' => $formation->désignation ?? $formation->nom,
                'annee' => $anneeAcademique,
                'date_generation' => now()->format('d/m/Y H:i')
            ],
            'statistiques' => $this->calculerStatistiquesAnnuel($etudiants)
        ];

        $pdf = PDF::loadView('note.annuelpdf', $data)
            ->setPaper('A4', 'landscape')
            ->setOptions([
                'defaultFont' => 'dejavu sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'dpi' => 150
            ]);

        $filename = 'releve_annuel_' . str_replace([' ', '/', '\\'], '_', $formation->désignation ?? $formation->nom) . '_' . $anneeAcademique . '_' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);

    } catch (\Exception $e) {
        Log::error('Erreur génération PDF annuel: ' . $e->getMessage());
        Log::error($e->getTraceAsString());
        return back()->with('error', 'Erreur lors de la génération du PDF: ' . $e->getMessage());
    }
}


private function determinerStatutAnnuel($tauxReussite)
{
    if ($tauxReussite >= 70) {
        return [
            'statut' => 'admis',
            'message' => 'Admis en année supérieure',
            'couleur' => 'success'
        ];
    } else {
        return [
            'statut' => 'non_admis',
            'message' => 'Non admis',
            'couleur' => 'danger'
        ];
    }
}



private function calculerColonnesSemestre($ues)
{
    $total = 0;
    foreach ($ues as $ue) {
        $total += count($ue->ecues) + 1; // +1 pour la colonne moyenne UE
    }
    return $total;
}

private function preparerDonneesSemestre($ues, $releveSemestre)
{
    $donnees = [
        'ues' => [],
        'ues_validees' => $releveSemestre['ues_validees'] ?? 0,
        'total_credits' => $releveSemestre['total_credits'] ?? 0,
        'moyenne_semestre' => $releveSemestre['moyenne_semestre'] ?? null,
        'total_ues' => $ues->count()
    ];

    foreach ($ues as $ue) {
        $ecuesData = [];
        
        foreach ($ue->ecues as $ecue) {
            $noteEcue = $releveSemestre['notes_ecues'][$ue->id][$ecue->id] ?? null;
            $moyenne = $noteEcue['moyenne'] ?? null;
            
            $ecuesData[] = [
                'nom' => $ecue->nom,
                'reference' => $ecue->référence,
                'moyenne' => $moyenne,
                'credit' => $ecue->pivot->crédits_ecue ?? 1,
                'valide' => $moyenne !== null && $moyenne >= 10
            ];
        }

        $moyenneUE = $releveSemestre['moyennes_ue'][$ue->id] ?? null;
        
        $donnees['ues'][] = [
            'nom' => $ue->nom,
            'credits' => $ue->crédits,
            'moyenne' => $moyenneUE,
            'valide' => $moyenneUE !== null && $moyenneUE >= 10,
            'ecues' => $ecuesData
        ];
    }

    return $donnees;
}

private function calculerStatistiquesAnnuel($etudiants)
{
    $totalEtudiants = count($etudiants);
    $admis = 0;
    $totalMoyenne = 0;
    $countMoyenne = 0;

    foreach ($etudiants as $etudiant) {
        $bilan = $etudiant['bilan_annuel'];
        if ($bilan['statut_annuel']['statut'] === 'admis') {
            $admis++;
        }
        
        if ($bilan['moyenne_annuelle'] !== null) {
            $totalMoyenne += $bilan['moyenne_annuelle'];
            $countMoyenne++;
        }
    }

    return [
        'nombre_etudiants' => $totalEtudiants,
        'taux_admission' => $totalEtudiants > 0 ? round(($admis / $totalEtudiants) * 100, 2) : 0,
        'moyenne_generale' => $countMoyenne > 0 ? round($totalMoyenne / $countMoyenne, 2) : 0,
        'nombre_admis' => $admis,
        'nombre_non_admis' => $totalEtudiants - $admis
    ];
}

// Assurez-vous que ces méthodes existent déjà dans votre contrôleur

public function releveAnnuelEtudiantPdf($idEtudiant, Request $request)
{
    try {
        Log::info('=== DÉBUT PDF RELEVÉ ANNUEL ÉTUDIANT ===', [
            'etudiant_id' => $idEtudiant,
            'request' => $request->all()
        ]);

        set_time_limit(120);
        ini_set('memory_limit', '256M');

        // 1. Récupérer l'étudiant
        $etudiant = Etudiant::with('inscription.formation')->findOrFail($idEtudiant);

        // 2. Déterminer l'année académique
        $anneeAcademique = $request->input('annee_academique');
        if (!$anneeAcademique) {
            $anneeAcademique = $etudiant->inscription()
                ->orderBy('année_scolaire', 'desc')
                ->value('année_scolaire');
        }

        if (!$anneeAcademique) {
            return back()->with('error', 'Aucune année académique trouvée.');
        }

        // 3. Inscription de l'année
        $inscription = $etudiant->inscription()
            ->where('année_scolaire', $anneeAcademique)
            ->with('formation')
            ->first();

        if (!$inscription) {
            return back()->with('error', "Aucune inscription pour l'année $anneeAcademique");
        }

        // 4. Déterminer les semestres (basé sur le niveau)
        $niveau = (int) filter_var($inscription->formation->niveau, FILTER_SANITIZE_NUMBER_INT);
        if ($niveau <= 0) {
            throw new \Exception('Niveau de formation invalide.');
        }
        $semestreDebut = ($niveau - 1) * 2 + 1;
        $semestres = [$semestreDebut, $semestreDebut + 1];

        // 5. Calcul des notes par semestre
        $donneesSemestres = [];
        $totalCreditsObtenus = 0;
        $totalCreditsPossibles = 0;
        $totalPoints = 0;
        $totalCreditsCalcules = 0;
        $totalUesValidees = 0;
        $totalUes = 0;

        foreach ($semestres as $semestre) {
            $ues = UE::where('idFormation', $inscription->idFormation)
                ->where('semestre', $semestre)
                ->with('ecues')
                ->orderBy('nom')
                ->get();

            if ($ues->isEmpty()) {
                continue;
            }

            $ecueIds = $ues->flatMap(fn($ue) => $ue->ecues->pluck('id'))->unique();
            $notes = Ecue_Inscription::where('idInscription', $inscription->id)
                ->whereIn('idECUE', $ecueIds)
                ->get()
                ->keyBy('idECUE');

            $uesValideesSemestre = 0;
            $creditsSemestre = 0;
            $creditsPossiblesSemestre = 0;
            $pointsSemestre = 0;
            $uesData = [];

            foreach ($ues as $ue) {
                $creditsPossiblesSemestre += $ue->crédits;

                $pointsUE = 0;
                $creditsUE = 0;

                foreach ($ue->ecues as $ecue) {
                    $note = $notes->get($ecue->id);
                    if ($note && $note->moyenneFinale !== null) {
                        $creditsECUE = $ecue->pivot->crédits_ecue ?? 1;
                        $pointsUE += $note->moyenneFinale * $creditsECUE;
                        $creditsUE += $creditsECUE;
                    }
                }

                $moyenneUE = $creditsUE > 0 ? $pointsUE / $creditsUE : null;
                $valide = $moyenneUE !== null && $moyenneUE >= 10;

                if ($valide) {
                    $uesValideesSemestre++;
                    $creditsSemestre += $ue->crédits;
                    $pointsSemestre += $moyenneUE * $ue->crédits;
                }

                $uesData[] = [
                    'nom' => $ue->nom,
                    'credits' => $ue->crédits,
                    'moyenne' => $moyenneUE,
                    'valide' => $valide
                ];
            }

            $moyenneSemestre = $creditsSemestre > 0 ? $pointsSemestre / $creditsSemestre : null;

            $donneesSemestres[$semestre] = [
                'ues' => $uesData,
                'ues_validees' => $uesValideesSemestre,
                'total_ues' => $ues->count(),
                'total_credits' => $creditsSemestre,
                'total_credits_possibles' => $creditsPossiblesSemestre,
                'moyenne_semestre' => $moyenneSemestre
            ];

            $totalUesValidees += $uesValideesSemestre;
            $totalUes += $ues->count();
            $totalCreditsObtenus += $creditsSemestre;
            $totalCreditsPossibles += $creditsPossiblesSemestre;

            if ($moyenneSemestre !== null) {
                $totalPoints += $moyenneSemestre * $creditsSemestre;
                $totalCreditsCalcules += $creditsSemestre;
            }
        }

        // 6. Bilan annuel
        $moyenneAnnuelle = $totalCreditsCalcules > 0 ? $totalPoints / $totalCreditsCalcules : null;
        $tauxReussite = $totalCreditsPossibles > 0 ? ($totalCreditsObtenus / $totalCreditsPossibles) * 100 : 0;

        $bilanAnnuel = [
            'moyenne_annuelle' => $moyenneAnnuelle,
            'total_ues_validees' => $totalUesValidees,
            'total_ues' => $totalUes,
            'total_credits_obtenus' => $totalCreditsObtenus,
            'total_credits_possibles' => $totalCreditsPossibles,
            'taux_reussite_credits' => $tauxReussite,
            'statut' => $this->determinerStatutAnnuel($tauxReussite)
        ];

        // 7. Génération du PDF
        $pdf = PDF::loadView('note.annuel_pdf', [
            'etudiant' => $etudiant,
            'formation' => $inscription->formation,
            'semestres' => $donneesSemestres,
            'bilan_annuel' => $bilanAnnuel,
            'annee_academique' => $anneeAcademique,
            'date_edition' => now()->format('d/m/Y à H:i')
        ])->setPaper('A4', 'portrait');

        // Nom du fichier sécurisé
        $safeMatricule = str_replace(['/', '\\'], '-', $etudiant->matricule);
        $filename = 'releve_annuel_' . $safeMatricule . '_' . $anneeAcademique . '.pdf';

        return $pdf->download($filename);

    } catch (\Exception $e) {
        Log::error($e);
        return back()->with('error', $e->getMessage());
    }
}

//repris☺
public function reprise(Request $request)
{
    // Récupérer les données pour les sélecteurs
    $formations = Formation::all();
    $anneesScolaires = Inscriptions::distinct()->pluck('année_scolaire')->filter();
    
    // Initialiser les variables
    $ues = collect();
    $formationId = $request->formation_id;
    $ueId = $request->ue_id;
    $anneeScolaire = $request->annee_scolaire;
    $message = null;
    $hasData = false;
    
    // Si une formation est sélectionnée, charger ses UEs
    if ($formationId) {
        $ues = UE::where('idFormation', $formationId)
            ->orderBy('semestre')
            ->orderBy('nom')
            ->get();
    }
    
    // Étape 1: Si aucun paramètre complet n'est fourni, afficher seulement les sélecteurs
    if (!$request->filled(['formation_id', 'ue_id', 'annee_scolaire'])) {
        return view('note.reprise', compact(
            'formations', 
            'anneesScolaires', 
            'ues',
            'formationId',
            'ueId',
            'anneeScolaire',
            'message',
            'hasData'
        ));
    }
    
    // Validation des paramètres
    $request->validate([
        'ue_id' => 'required|exists:ues,id',
        'formation_id' => 'required|exists:formations,id',
        'annee_scolaire' => 'required|string',
    ]);

    // Charger l'UE avec ses ECUEs et la relation pivot
    $ue = UE::with(['ecues' => function($query) {
        $query->withPivot('crédits_ecue');
    }])->findOrFail($ueId);
    
    // Récupérer les inscriptions qui ont cette UE en reprise
    $inscriptions = Inscriptions::where('idFormation', $formationId)
        ->where('année_scolaire', $anneeScolaire)
        ->whereHas('ue_validations', function($query) use ($ue) {
            $query->where('idUE', $ue->id)
                  ->where('est_reprise', true);
        })
        ->with(['etudiant', 
                'ue_validations' => function($q) use ($ue) {
                    $q->where('idUE', $ue->id);
                }])
        ->get();

    // Si aucun étudiant en reprise
    if ($inscriptions->isEmpty()) {
        $message = [
            'type' => 'warning',
            'content' => "Aucun étudiant n'a l'UE <strong>{$ue->nom}</strong> en reprise pour cette formation et année."
        ];
        
        return view('note.reprise', compact(
            'formations', 
            'anneesScolaires', 
            'ues',
            'formationId',
            'ueId',
            'anneeScolaire',
            'ue',
            'inscriptions',
            'message',
            'hasData'
        ));
    }

    // Récupérer tous les ECUEs de l'UE
    $allEcuesDeLUE = $ue->ecues;
    
    // Pour chaque inscription, récupérer les données de tous les ECUEs
    $ecuesParInscription = [];
    $ecueIds = $allEcuesDeLUE->pluck('id')->toArray();
    
    foreach ($inscriptions as $inscription) {
        $ecuesData = [];
        
        // Récupérer toutes les notes ECUE de cette inscription pour les ECUEs de l'UE
        $notesEcue = Ecue_Inscription::where('idInscription', $inscription->id)
            ->whereIn('idECUE', $ecueIds)
            ->with('ecue')
            ->get();

        foreach ($allEcuesDeLUE as $ecue) {
            $note = $notesEcue->where('idECUE', $ecue->id)->first();
            $moyenne = $note ? $note->moyenneFinale : null;
            
            // IMPORTANT : Si l'UE est en reprise, TOUS ses ECUEs sont considérés en reprise
            $estReprise = true; // Tous les ECUEs sont en reprise quand l'UE l'est
            
            $ecuesData[$ecue->id] = [
                'ecue' => $ecue,
                'note' => $note,
                'moyenne' => $moyenne,
                'est_reprise' => $estReprise, // Toujours true car UE en reprise
                'peut_modifier' => true // Tous modifiables
            ];
        }
        
        $ecuesParInscription[$inscription->id] = $ecuesData;
    }

    $hasData = true;

    return view('note.reprise', compact(
        'formations',
        'anneesScolaires',
        'ues',
        'formationId',
        'ueId',
        'anneeScolaire',
        'ue', 
        'inscriptions', 
        'ecuesParInscription',
        'allEcuesDeLUE',
        'message',
        'hasData'
    ));
}

public function storeReprise(Request $request)
{
    $request->validate([
        'ue_id' => 'required|exists:ues,id',
        'formation_id' => 'required|exists:formations,id',
        'annee_scolaire' => 'required|string',
        'notes' => 'required|array',
        'notes.*.*.note1_controle_continu' => 'nullable|numeric|min:0|max:20',
        'notes.*.*.note2_controle_continu' => 'nullable|numeric|min:0|max:20',
        'notes.*.*.note_examen_terminal' => 'nullable|numeric|min:0|max:20',
        'notes.*.*.note_rattrapage' => 'nullable|numeric|min:0|max:20',
        'notes.*.*.note_reprise' => 'nullable|numeric|min:0|max:20',
        'notes.*.*.date_evaluation' => 'nullable|date',
        'notes.*.*.est_reprise' => 'required|boolean',
    ]);

    DB::beginTransaction();
    
    try {
        $ue = UE::with('ecues')->findOrFail($request->ue_id);
        $formationId = $request->formation_id;
        $anneeScolaire = $request->annee_scolaire;
        
        $inscriptionsTraitees = 0;
        $ecuesTraites = 0;
        $ueValidationsToUpdate = [];

        foreach ($request->notes as $inscriptionId => $notesParEcue) {
            // Vérifier que l'inscription existe et que l'UE est en reprise pour cette inscription
            $inscription = Inscriptions::where('id', $inscriptionId)
                ->where('idFormation', $formationId)
                ->where('année_scolaire', $anneeScolaire)
                ->whereHas('ue_validations', function($query) use ($ue) {
                    $query->where('idUE', $ue->id)
                          ->where('est_reprise', true);
                })
                ->first();

            if (!$inscription) {
                continue;
            }

            $ecuesModifiesPourCetEtudiant = 0;

            foreach ($notesParEcue as $ecueId => $noteData) {
                // Vérifier que l'ECUE appartient à l'UE
                $ecue = $ue->ecues->where('id', $ecueId)->first();
                if (!$ecue) {
                    continue;
                }

                // Vérifier si c'est bien une reprise (le champ hidden est toujours présent)
                if (!isset($noteData['est_reprise']) || !$noteData['est_reprise']) {
                    continue;
                }

                // Vérifier si au moins une note est saisie (sauf note_reprise qui est optionnelle)
                $hasNotes = isset($noteData['note1_controle_continu']) ||
                           isset($noteData['note2_controle_continu']) ||
                           isset($noteData['note_examen_terminal']) ||
                           isset($noteData['note_rattrapage']) ||
                           isset($noteData['note_reprise']);

                if (!$hasNotes) {
                    continue;
                }

                // Calculer la nouvelle moyenne ECUE
                $moyenneECUE = $this->calculerMoyenneECUE($noteData);
                
                // Si note_reprise est fournie, l'utiliser comme note de reprise
                $noteReprise = null;
                if (isset($noteData['note_reprise']) && $noteData['note_reprise'] !== null && $noteData['note_reprise'] !== '') {
                    $noteReprise = (float)$noteData['note_reprise'];
                    // Si note_reprise est fournie, elle remplace la moyenne calculée
                    $moyenneECUE = $noteReprise;
                }

                // Déterminer la date d'évaluation
                $dateEvaluation = $noteData['date_evaluation'] ?? now();

                // Enregistrer la note - IMPORTANT: Si l'UE est en reprise, tous ses ECUEs sont en reprise
                $ecueInscription = Ecue_Inscription::updateOrCreate(
                    [
                        'idInscription' => $inscriptionId,
                        'idECUE' => $ecueId,
                    ],
                    [
                        'note1_controle_continu' => $noteData['note1_controle_continu'] ?? null,
                        'note2_controle_continu' => $noteData['note2_controle_continu'] ?? null,
                        'note_examen_terminal' => $noteData['note_examen_terminal'] ?? null,
                        'note_rattrapage' => $noteData['note_rattrapage'] ?? null,
                        'note_reprise' => $noteReprise,
                        'date_evaluation' => $dateEvaluation,
                        'moyenne' => $moyenneECUE,
                        'est_reprise' => true, // IMPORTANT: Tous les ECUEs sont en reprise quand l'UE l'est
                    ]
                );

                $ecuesModifiesPourCetEtudiant++;
                $ecuesTraites++;

                // Marquer l'UE pour mise à jour
                if (!isset($ueValidationsToUpdate[$inscriptionId])) {
                    $ueValidationsToUpdate[$inscriptionId] = [];
                }
                if (!in_array($ue->id, $ueValidationsToUpdate[$inscriptionId])) {
                    $ueValidationsToUpdate[$inscriptionId][] = $ue->id;
                }
            }

            if ($ecuesModifiesPourCetEtudiant > 0) {
                $inscriptionsTraitees++;
            }
        }

        // Mettre à jour les UEValidations
        foreach ($ueValidationsToUpdate as $inscriptionId => $ueIds) {
            foreach (array_unique($ueIds) as $ueId) {
                $this->mettreAJourUEValidation($inscriptionId, $ueId);
            }
        }

        DB::commit();
        
        return redirect()->route('notes.index')
            ->with('success', "{$inscriptionsTraitees} inscription(s) mise(s) à jour avec {$ecuesTraites} ECUE(s) repassé(s).");

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Erreur lors de l\'enregistrement des notes de reprise: ' . $e->getMessage());
        
        return redirect()->route('notes.index')
            ->with('error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage());
    }
}
}


