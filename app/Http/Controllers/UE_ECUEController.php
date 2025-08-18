<?php

namespace App\Http\Controllers;

use App\Models\UE_UCUE;
use App\Models\UE;
use App\Models\ECUE;
use Illuminate\Http\Request;

class UE_ECUEController extends Controller
{
    /**
     * Affiche la liste des associations UE ↔ ECUE.
     */
    public function index()
    {
        $ue_ecue = UE_UCUE::with(['ue', 'ecue'])->get();

        return view('ue_ecue.index', compact('ue_ecue'));
    }

    /**
     * Affiche le formulaire de création d'une association.
     */
    public function create()
    {
        $ues = UE::all();
        $ecues = ecue::all();

        return view('ue_ecue.create', compact('ues', 'ecues'));
    }

    public function creer(string $id)
    {
        $ues =UE_UCUE::with(['ecue'])->findOrFail($id);
        
        $ecues = ecue::all();

        return view('ue_ecue.associe', compact('ues', 'ecues'));
    }

    /**
     * Enregistre une nouvelle association UE ↔ ECUE.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idUE' => 'required|exists:u_e_s,id',
            'idECUE' => 'required|exists:e_c_u_e_s,id',
            'nbrHcours' => 'required|integer|min:0',
            'nbrHTD' => 'required|integer|min:0',
            'nbrHTPE' => 'required|integer|min:0',
        ]);

        UE_UCUE::create($request->only([
            'idUE',
            'idECUE',
            'nbrHcours',
            'nbrHTD',
            'nbrHTPE',
        ]));

        return redirect()->route('ue_ecue.index')->with('success', 'Association UE/ECUE créée avec succès.');
    }

    /**
     * Affiche une association spécifique.
     */
    public function show(string $id)
    {
        $ue_ecue = UE_UCUE::with(['ue', 'ecue'])->findOrFail($id);
        return view('ue_ecue.show', compact('ue_ecue'));
    }

    /**
     * Affiche le formulaire d'édition d'une association.
     */
    public function edit(string $id)
    {
        $ue_ecue = UE_UCUE::findOrFail($id);
        $ues = UE::all();
        $ecues = ECUE::all();

        return view('ue_ecue.edit', compact('ue_ecue', 'ues', 'ecues'));
    }

    /**
     * Met à jour une association existante.
     */
    public function update(Request $request, string $id)
    {
        $ue_ecue = UE_UCUE::findOrFail($id);

        $request->validate([
            'nbrHcours' => 'required|integer|min:0',
            'nbrHTD' => 'required|integer|min:0',
            'nbrHTPE' => 'required|integer|min:0',
        ]);

        $ue_ecue->update($request->only([
            'nbrHcours',
            'nbrHTD',
            'nbrHTPE',
        ]));

        return redirect()->route('ue_ecue.index')->with('success', 'Association mise à jour avec succès.');
    }

    /**
     * Supprime une association.
     */
    public function destroy(string $id)
    {
        $ue_ecue = UE_UCUE::findOrFail($id);
        $ue_ecue->delete();

        return redirect()->route('ue_ecue.index')->with('success', 'Association supprimée avec succès.');
    }

    public function save(Request $request, string $id)
    {
        $ue = UE_UCUE::findOrFail($id);
        $request->validate([
            'idECUE' => 'required|exists:e_c_u_e_s,id',
            'nbrHcours' => 'required|integer|min:0',
            'nbrHTD' => 'required|integer|min:0',
            'nbrHTPE' => 'required|integer|min:0',
        ]);
        UE_UCUE::create(([
            'idUE'=>$id,
            'idECUE'=>$request->input('idECUE'),
            'nbrHcours'=>$request->input('nbrHcours'),
            'nbrHTD'=>$request->input('nbrHTD'),
            'nbrHTPE'=>$request->input('nbrHTPE'),
        ]));

        return redirect()->route('ue_ecue.index')->with('success', 'Association UE/ECUE créée avec succès.');


    }
}
