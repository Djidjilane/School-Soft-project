<?php

namespace App\Http\Controllers;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\Routing\Controller;


class FormationControlller extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':view formation')->only(['index','show']);

        $this->middleware(PermissionMiddleware::class . ':create formation')->only(['create','store']);
        $this->middleware(PermissionMiddleware::class . ':edit formation')->only(['edit','update']);
        $this->middleware(PermissionMiddleware::class . ':delete formation')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $formation=formation::all();

        return view('formation.index', compact('formation'));

    }
    public function create()
    {
        return view('formation.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
          // Validation des données
            $request->validate([
                'nom' => 'required|string|max:255',
                'niveau' => 'required|in:1,2,3,4,5,6,7,8,9,10',
                'cycle' => 'required|in:Licence,Master,Doctorat',
                'désignation'=> 'required|string'
                
            ]);

            if ($request->cycle === 'Licence' && $request->niveau > 3) {
                return back()->withErrors(['niveau' => 'Le niveau pour une Licence ne peut pas dépasser 3.'])->withInput();
            }
        
            if ($request->cycle === 'Master' && $request->niveau > 2) {
                return back()->withErrors(['niveau' => 'Le niveau pour un Master ne peut pas dépasser 2.'])->withInput();
            }
        
            if ($request->cycle === 'Doctorat' && $request->niveau > 3) {
                return back()->withErrors(['niveau' => 'Le niveau pour un Doctorat ne peut pas dépasser 3.'])->withInput();
            }
        
            // Log:info($request->all());
            
            /* Traiter l'image
            if ($request->hasFile('photo')) {
                // Récupération du fichier
                $file = $request->file('photo');
                // Générer un nom unique pour l'image
                $imageName = uniqid().'_'.$file->getClientOriginalName();
                // Stockage dans storage/app/public/profil
                $path = $file->storeAs('formations', $imageName, 'public');
            } else {
                return response()->json([
                    'message' => 'fichier introuvable'
                ], 422);
            }
*/
            

        
            $formation = Formation::create([
                'nom' => $request->nom,

                'niveau' => $request->niveau,
                'cycle' => $request->cycle,
                'désignation' => $request->désignation
            ]);
            //logger($offreEmploi->all()) ;
            
            

            // Retourner une réponse JSON
            return redirect()->route('formation.index')->with('success',' LA formation a été créée avec succès');;
        } catch (\Exception $e) {
            /*return [
                "message" => "Une erreur est survenue lors de la création du formation",
                "erreur" => $e->getMessage()
            ];*/
           

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $formation = Formation::findOrFail($id);
        return view('Formation_show', compact('formation'));
    }
    public function edit(string $id)
    {
        $formation = Formation::findOrFail($id);
        return view('formation.edit', compact('formation'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validation des données
       
        $formation = Formation::findOrFail($id);
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau' => 'required|in:1,2,3,4,5,6,7,8,9,10',
            'cycle' => 'required|in:Licence,Master,Doctorat',
            'désignation'=> 'required|string'

        ]);
        
        $formation->update($request->only(['nom', 'niveau', 'cycle', 'désignation']));
        
        // Redirection vers la liste avec un message de succès
        return redirect()->route('formation.index')->with('success', 'formation mis à jour avec succès.');
    }

    /**
     * Supprimer un régime spécifique.
     */
    public function destroy(string $id)
    {
        $formation = Formation::findOrFail($id);
        $formation->delete();

        // Redirection vers la liste avec un message de succès
        return redirect()->route('formation.index')->with('success', 'formation supprimé avec succès.');
    }

    public function liste_ue(string $id)
    {
        $formation = Formation::with('UE')->findOrFail($id);
        return view('formation.ue', compact('formation'));
    }
    public function liste_etudiant(string $id)
    {
        $formation = Formation::with('étudiant')->findOrFail($id);
        return view('formation.etudiant', compact('formation'));
    }
}
