<?php

namespace App\Http\Controllers;

use App\Models\ecue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ECUEController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ecue = ecue::all();

        return view('ecue.index', compact('ecue'));

    }
    public function create()
    {
        return view('ecue.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
         
            // Vérifier si l'utilisateur est authentifié
            //$user = Auth::user();
            
            
            

            // Validation des données
            $request->validate([
                'nom' => 'required|string|max:255',
            ]);
        
            $ecue = ecue::create([
                'nom' => $request->nom,
            ]);
            //logger($offreEmploi->all()) ;
            
            

            // Retourner une réponse JSON
            return redirect()->route('ecue.index')->with('success',' LA ecue a été créée avec succès');;
        } catch (\Exception $e) {
            return [
                "message" => "Une erreur est survenue lors de la création du ecue",
                "erreur" => $e->getMessage()
            ];
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ecue = ecue::findOrFail($id);
        return view('ecue_show', compact('ecue'));
    }
    public function edit(string $id)
    {
        $ecue = ecue::findOrFail($id);
        return view('ecue.edit', compact('ecue'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validation des données
       
        $ecue = ecue::findOrFail($id);
        $request->validate([
            'nom' => 'required|string|max:255',
             ]);
        
        $ecue->update($request->only(['nom']));
        
        // Redirection vers la liste avec un message de succès
        return redirect()->route('ecue.index')->with('success', 'ecue mis à jour avec succès.');
    }

    /**
     * Supprimer un régime spécifique.
     */
    public function destroy(string $id)
    {
        $ecue = ecue::findOrFail($id);
        $ecue->delete();

        // Redirection vers la liste avec un message de succès
        return redirect()->route('ecue.index')->with('success', 'ecue supprimé avec succès.');
    }
}
