<?php

namespace App\Http\Controllers;
use App\Models\Formation;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EtudiantsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiant = Etudiant::all();

        return view('etudiant.index', compact('etudiant'));

    }
    public function create()
    {
        $formation= Formation::all();
        return view('etudiant.create', compact('formation'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'matricule' => 'required|string|max:255|unique:etudiants',
            'nom' => 'required|string|max:255',
            'prénom' => 'required|string|max:255',
            'date_de_naissance' => 'required|date',
            'date_inscription' => 'required|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2550',
            'num'=>'required|string',
            'adresse'=>'required|string|max:255',
            'parent1_nom'=>'required|string|max:255',
            'parent1_tel'=>'required|string|max:255',
            'parent2_nom'=>'required|string|max:255',
            'parent2_tel'=>'required|string|max:255',
            'sexe' => 'required|in:Masculin,Féminin',
            'nationalité'=>'required|string|max:255',
            'mode_inscription'=>'required|in:Payant,Bourse,Demi_Bourse',
            'etat'=>'required|in:Redouble,Passe',
            'année_académique'=>'required|string',
            'idFormation' => 'required|exists:formations,id',
        
        ]);
        $photoPath=null;
        if($request->hasFile('photo')){
            $photoPath = $request->file('photo')->store('photos', 'public');
        }
    
        // Création de l'UE
        Etudiant::create([
            'matricule'=> $request->matricule,
            'nom' => $request->nom,
            'prénom' => $request->prénom,
            'date_de_naissance' => $request->date_de_naissance,
            'date_inscription' => $request->date_inscription,
            'photo' => $photoPath,
            'num' => $request->num,
            'sexe' => $request->sexe,
            'adresse' => $request->adresse,
            'parent1_nom' => $request->parent1_nom,
            'parent1_tel' => $request->parent1_tel,
            'parent2_nom' => $request->parent2_nom,
            'parent2_tel' => $request->parent2_tel,        
            'idFormation' => $request->idFormation,
            'mode_inscription' => $request->mode_inscription,
            'etat' => $request->etat,
            'année_académique'=> $request->année_académique,
            'nationalité'=> $request->nationalité,
        
        ]);
    
        return redirect()->route('etudiant.index')->with('success', 'etudiant créée avec succès.');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $etudiant = Etudiant::findOrFail($id);
        return view('etudiant.show', compact('etudiant'));
    }
    public function edit(string $id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $formation= Formation::all();
        return view('etudiant.edit', compact('etudiant', 'formation'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $etudiant = etudiant::findOrFail($id);
    
        // Validation des données
        $request->validate([
            'matricule' => 'required|string|max:255|unique:etudiant',
            'nom' => 'required|string|max:255',
            'prénom' => 'required|string|max:255',
            'date_de_naissance' => 'required|date',
            'date_inscription' => 'required|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'num'=>'required|string',
            'adresse'=>'required|string|max:255',
            'parent1_nom'=>'required|string|max:255',
            'parent1_tel'=>'required|string|max:255',
            'parent2_nom'=>'required|string|max:255',
            'parent2_tel'=>'required|string|max:255',
            'sexe' => 'required|in:Masculin, Féminin',
            'nationalité'=>'required|string|max:255',
            'mode_inscription'=>'required|in: Payant, Bourse, Demi_Bourse',
            'etat'=>'required|in:Redouble, Passe',
            'année_académique'=>'required|string',
            'idFormation' => 'required|exists:formations,id',

        ]);
        $photoPath=null;
        if($request>hasFile('photo')){
            $photoPath = $request->file('photo')->store('photos', 'public');
        }
    
        // Mise à jour
        $etudiant->update([
            'matricule'=> $request->matricule,
            'nom' => $request->nom,
            'prénom' => $request->prénom,
            'date_de_naissance' => $request->date_de_naissance,
            'date_inscription' => $request->date_inscription,
            'photo' => $$photoPath,
            'num' => $request->num,
            'adresse' => $request->adresse,
            'parent1_nom' => $request->parent1_nom,
            'parent1_tel' => $request->parent1_tel,
            'parent2_nom' => $request->parent2_nom,
            'parent2_tel' => $request->parent2_tel,
            'mode_inscription' => $request->mode_inscription,
            'etat' => $request->etat,
            'nationalité'=> $request->nationalité,

            'année_académique'=> $request->année_académique,
            'idFormation' => $request->idFormation,
        ]);
    
        return redirect()->route('etudiant.index')->with('success', 'etudiant mise à jour avec succès.');
    }
        /**
     * Supprimer un étudiant spécifiqetudiant.
     */
    public function destroy(string $id)
    {
        $etudiant = etudiant::findOrFail($id);
        $etudiant->delete();

        // Redirection vers la liste avec un message de succès
        return redirect()->route('etudiant.index')->with('success', 'etudiant supprimé avec succès.');
    }


}
