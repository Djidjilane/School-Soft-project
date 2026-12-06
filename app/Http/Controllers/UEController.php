<?php

namespace App\Http\Controllers;
use App\Models\Formation;
use App\Models\UE;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\Routing\Controller;

class UEController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':view ue')->only(['index','show']);

        $this->middleware(PermissionMiddleware::class . ':create ue')->only(['create','store']);
        $this->middleware(PermissionMiddleware::class . ':edit ue')->only(['edit','update']);
        $this->middleware(PermissionMiddleware::class . ':delete ue')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ue = UE::all();

        return view('UE.index', compact('ue'));

    }
    public function create()
    {
        $formation= Formation::all();
        return view('UE.create', compact('formation'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'code' => 'required|string|max:255',

            'nom' => 'required|string|max:255',
            'crédits' => 'required|integer|min:0',
            'semestre' => 'required|integer|between:1,10',
            'typeUE' => 'required|in:Fondamentale,Spécialité,Méthodologie,Culture Générale',
            'idFormation' => 'required|exists:formations,id',
        ]);
        $formation = Formation::findOrFail($request->idFormation);

        // Exemple de règles : Licence 2 => semestre max 2, Licence 3 => semestre max 6, Master 1 => semestre 7-8
        $semestresParCycle = [
            'Licence' => [
                1 => [1, 2],
                2 => [3, 4],
                3 => [5, 6],
            ],
            'Master' => [
                1 => [7, 8],
                2 => [9, 10],
            ]
        ];
    
        $semestresValides = $semestresParCycle[$formation->cycle][$formation->niveau] ?? [];
    
        if (!in_array($request->semestre, $semestresValides)) {
            return back()->withErrors(['semestre' => 'Semestre invalide pour ce cycle et niveau']);
        }
        // Création de l'UE
        UE::create([
            'code' => $request->code,

            'nom' => $request->nom,
            'crédits' => $request->crédits,
            'semestre' => $request->semestre,
            'typeUE' => $request->typeUE,
            'idFormation' => $request->idFormation,
        ]);

    
        return redirect()->route('ue.index')->with('success', 'UE créée avec succès.');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ue = ue::findOrFail($id);
        return view('UE.show', compact('ue'));
    }
    public function edit(string $id)
    {
        $ue = ue::findOrFail($id);
        $formation= Formation::all();
        return view('UE.edit', compact('ue', 'formation'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $ue = UE::findOrFail($id);
    
        // Validation des données
        $request->validate([
            'code' => 'required|string|max:255',

            'nom' => 'required|string|max:255',
            'crédits' => 'required|integer|min:0',
            'semestre' => 'required|integer|between:1,10',
            'typeUE' => 'required|in:Fondamentale,Spécialité,Méthodologie,Culture Générale',
            'idFormation' => 'required|exists:formations,id',
        ]);
    
        // Mise à jour
        $ue->update([
            'code' => $request->code,

            'nom' => $request->nom,
            'crédits' => $request->crédits,
            'semestre' => $request->semestre,
            'typeUE' => $request->typeUE,
            'idFormation' => $request->idFormation,
        ]);

        $formation = Formation::findOrFail($request->idFormation);

        // Exemple de règles : Licence 2 => semestre max 2, Licence 3 => semestre max 6, Master 1 => semestre 7-8
        $semestresParCycle = [
            'Licence' => [
                1 => [1, 2],
                2 => [3, 4],
                3 => [5, 6],
            ],
            'Master' => [
                1 => [7, 8],
                2 => [9, 10],
            ]
        ];
    
        $semestresValides = $semestresParCycle[$formation->cycle][$formation->niveau] ?? [];
    
        if (!in_array($request->semestre, $semestresValides)) {
            return back()->withErrors(['semestre' => 'Semestre invalide pour ce cycle et niveau']);
        }
    
        //UE::update($request->all());

        return redirect()->route('ue.index')->with('success', 'UE mise à jour avec succès.');
    }
        /**
     * Supprimer un régime spécifique.
     */
    public function destroy(string $id)
    {
        $ue = UE::findOrFail($id);
        $ue->delete();

        // Redirection vers la liste avec un message de succès
        return redirect()->route('UE.index')->with('success', 'ue supprimé avec succès.');
    }

    public function ecues(string $id)
{
    $ue = UE::with('ecues')->findOrFail($id);
    return view('ue.ecues', compact('ue'));
}

}
