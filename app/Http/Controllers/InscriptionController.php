<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Inscriptions;
use App\Models\UEValidation;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\Routing\Controller;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Nette\Schema\ValidationException;

class InscriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view inscription')->only(['index','show']);

        $this->middleware(PermissionMiddleware::class . ':create inscription')->only(['create','store']);
        $this->middleware(PermissionMiddleware::class . ':edit inscription')->only(['edit','update']);
        $this->middleware(PermissionMiddleware::class . ':delete inscription')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    // Récupérer les années académiques distinctes
    $annees = Inscriptions::select('année_scolaire')
        ->distinct()
        ->orderBy('année_scolaire', 'desc')
        ->pluck('année_scolaire')
        ->filter();

    // Récupérer toutes les formations
    $formations = Formation::orderBy('désignation')->get();

    // Construire la requête avec les relations
    $query = Inscriptions::with(['formation', 'etudiant']);

    // Appliquer les filtres
    if ($request->filled('annee_academique')) {
        $query->where('année_scolaire', $request->annee_academique);
    }

    if ($request->filled('idFormation')) {
        $query->where('idFormation', $request->idFormation);
    }

    // Paginer les résultats (inscriptions, pas étudiants)
    $inscriptions = $query->latest()->paginate(20);

    return view('inscription.index', compact('inscriptions', 'annees', 'formations'));
}


public function exportIndex(Request $request)
{
    // Récupérer les filtres depuis la requête
    $anneeAcademique = $request->get('annee_academique');
    $idFormation = $request->get('idFormation');
    
    // Vérifier qu'au moins un filtre est présent
    if (empty($anneeAcademique) || empty($idFormation)) {
        return redirect()->route('inscription.index')
            ->with('error', 'Veuillez sélectionner une formation et une année académique avant d\'exporter.')
            ->withInput();
    }
    
    // Récupérer la formation
    $formation = Formation::findOrFail($idFormation);
    
    // CORRECTION : Construire la requête avec jointure pour pouvoir trier
    $query = Inscriptions::with(['formation', 'etudiant'])
        ->join('etudiants', 'inscriptions.idEtudiant', '=', 'etudiants.id')
        ->where('inscriptions.année_scolaire', $anneeAcademique)
        ->where('inscriptions.idFormation', $idFormation)
        ->orderBy('etudiants.nom')
        ->orderBy('etudiants.prénom')
        ->select('inscriptions.*'); // Important : ne sélectionner que les colonnes inscriptions
    
    // Récupérer les inscriptions filtrées
    $inscriptions = $query->get();
    
    // Vérifier s'il y a des données
    if ($inscriptions->isEmpty()) {
        return redirect()->route('inscription.index')
            ->with('error', 'Aucun étudiant trouvé pour les critères sélectionnés.')
            ->withInput();
    }
    
    // Compter les statistiques
    $countMasculin = $inscriptions->filter(function($inscription) {
        return $inscription->etudiant && $inscription->etudiant->sexe == 'Masculin';
    })->count();
    
    $countFeminin = $inscriptions->filter(function($inscription) {
        return $inscription->etudiant && $inscription->etudiant->sexe == 'Féminin';
    })->count();
    
    // Calculer les âges
    $ages = $inscriptions->map(function($inscription) {
        if ($inscription->etudiant && $inscription->etudiant->date_de_naissance) {
            return \Carbon\Carbon::parse($inscription->etudiant->date_de_naissance)->age;
        }
        return null;
    })->filter()->values();
    
    $moyenneAge = $ages->isNotEmpty() ? round($ages->avg(), 1) : null;
    $ageMin = $ages->isNotEmpty() ? $ages->min() : null;
    $ageMax = $ages->isNotEmpty() ? $ages->max() : null;
    
    // Préparer les données pour le PDF
    $donneesEtudiants = $inscriptions->map(function($inscription) {
        $etudiant = $inscription->etudiant;
        $dateNaissance = $etudiant->date_de_naissance ? \Carbon\Carbon::parse($etudiant->date_de_naissance) : null;
        $age = $dateNaissance ? $dateNaissance->age : null;
        
        return [
            'matricule' => $etudiant->matricule ?? 'N/A',
            'nom' => strtoupper($etudiant->nom ?? 'N/A'),
            'prenom' => $etudiant->prénom ?? 'N/A',
            'date_naissance' => $dateNaissance ? $dateNaissance->format('d/m/Y') : 'N/A',
            'sexe' => $etudiant->sexe ?? 'N/A',
            'age' => $age,
            'modalite_paiement' => $inscription->modalité_paiement ?? 'N/A',
        ];
    });
    
    // Générer le nom du fichier
    $filename = "liste-etudiants-" . Str::slug($formation->désignation) . "-" . 
               str_replace('/', '-', $anneeAcademique) . "-" . 
               now()->format('Y-m-d') . '.pdf';
    
    // Générer le PDF
    $pdf = PDF::loadView('inscription.liste', [
        'donneesEtudiants' => $donneesEtudiants,
        'formation' => $formation,
        'annee_academique' => $anneeAcademique,
        'countMasculin' => $countMasculin,
        'countFeminin' => $countFeminin,
        'moyenneAge' => $moyenneAge,
        'ageMin' => $ageMin,
        'ageMax' => $ageMax,
        'total' => $inscriptions->count(),
    ]);
    
    // Configuration du PDF
    $pdf->setPaper('A4', 'portrait');
    $pdf->setOptions([
        'defaultFont' => 'sans-serif',
        'isHtml5ParserEnabled' => true,
        'isRemoteEnabled' => true,
        'dpi' => 150,
    ]);
    
    // Télécharger le PDF
    return $pdf->download($filename);
}



    /**
     * Show the form for creating a new resource.
     */


    /**
     * Store a newly created resource in storage.
     */
    public function create()
    {
        $formations = Formation::orderBy('cycle')->orderBy('niveau')->get();
        $etudiants = Etudiant::all();
        
        return view('inscription.create', compact('formations', 'etudiants'));
    }
    
    // Stocker une nouvelle inscription
   public function store(Request $request)
{
    $request->validate([
        'idEtudiant' => 'required|exists:etudiants,id',
        'idFormation' => 'required|exists:formations,id',
        'date_inscription' => 'required|date',
        'année_scolaire' => 'required|string',
        'modalité_paiement' => 'required|in:Payant,Bourse,Demi_Bourse',
        'etat' => 'required|in:nouveau,redoublement,reprise',
    ]);

    try {

        // Vérification doublon
        $existe = Inscriptions::where('idEtudiant', $request->idEtudiant)
            ->where('année_scolaire', $request->année_scolaire)
            ->exists();

        if ($existe) {
            return redirect()->back()
                ->with('error', 'Cet étudiant est déjà inscrit pour cette année scolaire')
                ->withInput();
        }

        // création
        Inscriptions::create([
            'idEtudiant' => $request->idEtudiant,
            'idFormation' => $request->idFormation,
            'date_inscription' => $request->date_inscription,
            'année_scolaire' => $request->année_scolaire,
            'modalité_paiement' => $request->modalité_paiement,
            'etat' => $request->etat,
        ]);

        return redirect()
            ->route('inscription.index')
            ->with('success', 'Inscription créée avec succès');

    } catch (\Exception $e) {

        Log::error('Erreur création inscription:', [
            'message'=>$e->getMessage()
        ]);

        return redirect()->back()
            ->with('error', $e->getMessage())
            ->withInput();
    }
}
/**/     public function verifierEligibilite(Request $request)
    {
        try {
            //Log::info('Début vérification éligibilité', $request->all());
            
            // Validation basique
            $request->validate([
                'idEtudiant' => 'required|exists:etudiants,id',
                'idFormation' => 'required|exists:formations,id',
                'type_inscription' => 'nullable|in:nouveau,redoublement,reprise'
            ]);
            
            $etudiant = Etudiant::find($request->idEtudiant);
            $formationCible = Formation::find($request->idFormation);
            $typeInscription = $request->type_inscription ?? 'nouveau';
            
            // Récupérer la dernière inscription
            $derniereInscription = Inscriptions::with('formation')
                ->where('idEtudiant', $request->idEtudiant)
                ->orderBy('année_scolaire', 'desc')
                ->first();
            
            $resultat = [
                'success' => true,
                'eligible' => true,
                'message' => '',
                'details' => [],
                'etat_recommande' => 'En Cours'
            ];
            
            // Si première inscription
            if (!$derniereInscription) {
                $resultat['message'] = '✅ Première inscription - Étudiant éligible';
                $resultat['etat_recommande'] = 'En Cours';
                
                return view('inscription.verification', compact('resultat'));
            }
            
            $formationActuelle = $derniereInscription->formation;
            Log::info('Vérification éligibilité', $request->all());
            // Vérifier selon le type d'inscription
            switch ($typeInscription) {
                case 'redoublement':
                    $resultat = $this->verifierRedoublement($formationActuelle, $formationCible, $derniereInscription);
                    break;
                    
                case 'reprise':
                    $resultat = $this->verifierReprise($formationActuelle, $formationCible, $derniereInscription);
                    break;
                    
                default: // 'nouveau'
                    $resultat = $this->verifierPassageClasseSuperieure($formationActuelle, $formationCible, $derniereInscription);
                    break;
            }
            
            return view('inscription.verification', compact('resultat'));
            
        } catch (\Exception $e) {
            Log::error('Erreur vérification:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            $resultat = [
                'success' => false,
                'eligible' => false,
                'message' => '❌ Erreur technique: ' . $e->getMessage(),
                'details' => []
            ];
            
            return view('inscription.verification', compact('resultat'));
        }
    }
    
    // Calculer pourcentage UE validées - Version sans Schema::hasTable
    private function calculerPourcentageUEValidees($inscription)
    {
        try {
            // Méthode 1: Vérifier avec try-catch si les modèles existent
            $totalUE = $inscription->formation->UE()->count();
            
            if ($totalUE === 0) {
                return 0;
            }
            
            // Essayer de compter les UE validées
            try {
                $UEValidees = UEValidation::where('idInscription', $inscription->id)
                    ->where('est_valide', true)
                    ->count();
            } catch (\Exception $e) {
                // Si la table n'existe pas, retourner 0
                Log::warning('Table UEValidation probablement inexistante');
                return 0;
            }
            
            return ($UEValidees / $totalUE) * 100;
            
        } catch (\Exception $e) {
            Log::warning('Erreur calcul UE:', ['error' => $e->getMessage()]);
            return 0;
        }
    }
    
    // Vérifier passage en classe supérieure - Version simplifiée
    private function verifierPassageClasseSuperieure($formationActuelle, $formationCible, $inscription)
    {
        $resultat = [
            'success' => true,
            'eligible' => false,
            'message' => '',
            'details' => [],
            'etat_recommande' => 'Passe'
        ];
        
        // Vérifier si la formation cible est supérieure
        if (!$this->estFormationSuperieure($formationCible, $formationActuelle)) {
            $resultat['message'] = '❌ La formation cible n\'est pas supérieure à la formation actuelle';
            $resultat['details'] = [
                'formation_actuelle' => $formationActuelle->désignation . ' (' . $formationActuelle->cycle . ' ' . $formationActuelle->niveau . ')',
                'formation_cible' => $formationCible->désignation . ' (' . $formationCible->cycle . ' ' . $formationCible->niveau . ')'
            ];
            return $resultat;
        }
        
        // Calculer le pourcentage d'UE validées (méthode simplifiée)
        try {
            $pourcentageUE = $this->calculerPourcentageUEValideesSimple($inscription);
            
            if ($pourcentageUE >= 70) {
                $resultat['eligible'] = true;
                $resultat['message'] = '✅ Passage en classe supérieure autorisé (UE validées ≥ 70%)';
                $resultat['details'] = [
                    'pourcentage_valide' => $pourcentageUE,
                    'pourcentage_requis' => 70,
                    'formation_actuelle' => $formationActuelle->désignation,
                    'formation_cible' => $formationCible->désignation
                ];
            } else {
                $resultat['message'] = '❌ Passage refusé : moins de 70% d\'UE validées';
                $resultat['details'] = [
                    'pourcentage_valide' => $pourcentageUE,
                    'pourcentage_requis' => 70,
                    'formation_actuelle' => $formationActuelle->désignation,
                    'formation_cible' => $formationCible->désignation
                ];
            }
        } catch (\Exception $e) {
            // Si erreur de calcul, on refuse par sécurité
            $resultat['message'] = '❌ Erreur de vérification des UE validées';
            $resultat['details'] = [
                'erreur' => 'Impossible de vérifier les UE validées',
                'formation_actuelle' => $formationActuelle->désignation,
                'formation_cible' => $formationCible->désignation
            ];
        }
        
        return $resultat;
    }
    
    // Version ultra-simple pour calculer le pourcentage (sans vérification de table)
    private function calculerPourcentageUEValideesSimple($inscription)
    {
        // Pour les tests, on peut simuler des valeurs
        // Option 1: Retourner toujours 80% pour tester le succès
        // return 80.0;
        
        // Option 2: Retourner toujours 50% pour tester l'échec
        // return 50.0;
        
        // Option 3: Vérifier si des données existent réellement
        try {
            // Essayer de récupérer les données réelles
            $totalUE = $inscription->formation->UE()->count();
            
            if ($totalUE === 0) {
                return 0;
            }
            
            // Vérifier si la table UEValidation existe en essayant une requête simple
            try {
                $query = DB::table('ue_validations')
                    ->where('idInscription', $inscription->id)
                    ->where('est_valide', true);
                
                $UEValidees = $query->count();
            } catch (\Exception $e) {
                // Table probablement inexistante
                return 0;
            }
            
            return ($UEValidees / $totalUE) * 100;
            
        } catch (\Exception $e) {
            // En cas d'erreur, retourner 0
            return 0;
        }
    }
    
    // Vérifier si formation B est supérieure à formation A
    private function estFormationSuperieure($formationB, $formationA)
    {
        $cycles = ['Licence' => 1, 'Master' => 2, 'Doctorat' => 3];
        
        $cycleA = $cycles[$formationA->cycle] ?? 0;
        $cycleB = $cycles[$formationB->cycle] ?? 0;
        
        // Si cycle supérieur
        if ($cycleB > $cycleA) {
            return true;
        }
        
        // Même cycle, vérifier niveau
        if ($cycleB == $cycleA) {
            return $formationB->niveau > $formationA->niveau;
        }
        
        return false;
    }

    
    // Vérifier l'éligibilité (pour appel AJAX)
    

    
    // Logique interne de vérification d'éligibilité
    private function verifierEligibiliteInterne($idEtudiant, $idFormation, $typeInscription)
    {
        $etudiant = Etudiant::find($idEtudiant);
        $formationCible = Formation::find($idFormation);
        
        // Récupérer la dernière inscription
        $derniereInscription = Inscriptions::with('formation')
            ->where('idEtudiant', $idEtudiant)
            ->orderBy('année_scolaire', 'desc')
            ->first();
        
        // Si première inscription
        if (!$derniereInscription) {
            return [
                'eligible' => true,
                'message' => 'Première inscription',
                'details' => []
            ];
        }
        
        $formationActuelle = $derniereInscription->formation;
        
        // Vérifier selon le type d'inscription
        switch ($typeInscription) {
            case 'redoublement':
                return $this->verifierRedoublement($formationActuelle, $formationCible, $derniereInscription);
                
            case 'reprise':
                return $this->verifierReprise($formationActuelle, $formationCible, $derniereInscription);
                
            default:
                return $this->verifierPassageClasseSuperieure($formationActuelle, $formationCible, $derniereInscription);
        }
    }

    
    // Vérifier le redoublement
    private function verifierRedoublement($formationActuelle, $formationCible, $inscription)
    {
        $resultat = [
            'success' => true,
            'eligible' => false,
            'message' => '',
            'details' => [],
            'etat_recommande' => 'Redouble'
        ];
        
        // Pour redoublement, vérifier que c'est la même formation
        if ($formationActuelle->id == $formationCible->id) {
            $resultat['eligible'] = true;
            $resultat['message'] = '✅ Redoublement autorisé';
            $resultat['details'] = [
                'formation' => $formationActuelle->désignation . ' (' . $formationActuelle->cycle . ' ' . $formationActuelle->niveau . ')'
            ];
        } else {
            $resultat['eligible'] = false;
            $resultat['message'] = '❌ Redoublement impossible : formation différente';
            $resultat['details'] = [
                'formation_actuelle' => $formationActuelle->désignation . ' (' . $formationActuelle->cycle . ' ' . $formationActuelle->niveau . ')',
                'formation_cible' => $formationCible->désignation . ' (' . $formationCible->cycle . ' ' . $formationCible->niveau . ')'
            ];
        }
        
        return $resultat;
    }

    
    // Vérifier la reprise d'études
    private function verifierReprise($formationActuelle, $formationCible, $inscription)
    {
        $resultat = [
            'success' => true,
            'eligible' => true,
            'message' => '✅ Reprise d\'études autorisée',
            'details' => [],
            'etat_recommande' => 'En Cours'
        ];
        
        // Pour reprise, on autorise généralement
        $resultat['details'] = [
            'formation_actuelle' => $formationActuelle->désignation . ' (' . $formationActuelle->cycle . ' ' . $formationActuelle->niveau . ')',
            'formation_cible' => $formationCible->désignation . ' (' . $formationCible->cycle . ' ' . $formationCible->niveau . ')'
        ];
        
        return $resultat;
    }
   

    
    // Vérifier le passage en classe supérieure
   
    
    // Vérifier si une formation est supérieure à une autre

    /**
     * Display the specified resource.
     */
   /* public function store(Request $request)
    {
        $request->validate([
            'idEtudiant' => 'required|exists:etudiants,id',
            'idFormation' => 'required|exists:formations,id',
            'année_scolaire' => 'required|string',
            'date_inscription' => 'required|date',
            'modalité_paiement' => 'required|in:Payant,Bourse,Demi_Bourse',
            'etat' => 'required|in:Redouble,Passe,En Cours'
        ]);
        
        // Vérifier si l'étudiant peut s'inscrire
        $validation = Inscriptions::peutSInscrireClasseSuperieure(
            $request->idEtudiant, 
            $request->idFormation
        );
        
        if (!$validation['peut_s_inscrire']) {
            return redirect()->back()
                ->with('error', 'Étudiant non éligible : ' . $validation['raison'] . 
                      ' (' . number_format($validation['pourcentage_valide'] ?? 0, 1) . '%)')
                ->withInput();
        }
        
        // Créer l'inscription
        $inscription = Inscriptions::create([
            'idEtudiant' => $request->idEtudiant,
            'idFormation' => $request->idFormation,
            'année_scolaire' => $request->année_scolaire,
            'etat' => 'active',
            'date_inscription' => now()
        ]);
        
        return redirect()->route('inscriptions.index')
            ->with('success', 'Inscription créée avec succès!');
    }
    
    // NOUVELLE : Méthode pour vérifier l'éligibilité avant inscription
    public function verifierEligibilite(Request $request)
    {
        $validation = Inscriptions::peutSInscrireClasseSuperieure(
            $request->idEtudiant, 
            $request->idFormation
        );
        
        return response()->json($validation);
    }*/

    public function show($id)
    {
        // Charger l'inscription avec toutes les relations nécessaires
        $inscription = Inscriptions::with([
            'etudiant', 
            'formation',
            //'notes.ecue' // Si vous avez une relation vers les ECUEs
        ])->findOrFail($id);

        return view('inscription.show', compact('inscription'));
    }
    public function exportPdf($id)
    {
        $inscription = Inscriptions::with([
            'etudiant', 
            'formation',
            'notes.ecue'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('inscription.pdf', compact('inscription'));
        
        return $pdf->download('inscription-' . $inscription->id . '-' . $inscription->etudiant->nom . '.pdf');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $inscription = Inscriptions::findOrFail($id);
        $formation= Formation::all();
        $etudiant = Etudiant::all();
        return view('inscription.edit', compact('etudiant', 'formation', 'inscription'));

        //
    }

    /**
     * Update the specified resource in storage.
     */public function update(Request $request, string $id)
{
    $inscription = Inscriptions::findOrFail($id);
    $request->validate([
        'idEtudiant' => 'required|exists:etudiants,id',
        'idFormation' => 'required|exists:formations,id',
        'date_inscription' => 'required|date',
        'annee_scolaire' => 'required|string',
        'modalite_paiement' => 'required|in:Payant,Bourse,Demi_Bourse',
        'etat' => 'required|in:nouveau,redoublement,reprise',
    ]);
    $inscription->update([
        'idEtudiant' => $request->idEtudiant,
        'idFormation' => $request->idFormation,
        'date_inscription' => $request->date_inscription,
        'annee_scolaire' => $request->annee_scolaire,
        'modalite_paiement' => $request->modalite_paiement,
        'etat' => $request->etat,
    ]);
    return redirect()
        ->route('inscription.index')
        ->with('success', 'Inscription mise à jour avec succès');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $inscription = Inscriptions::findOrFail($id);
        $inscription->delete();

        // Redirection vers la liste avec un message de succès
        return redirect()->route('inscription.index')->with('success', 'inscription supprimé avec succès.');

        //
    }
}
