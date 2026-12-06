<?php

namespace App\Http\Controllers;
//il reste à modifier creer & save
use App\Models\UE_UCUE;
use App\Models\UE;
use App\Models\ECUE;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
class UE_ECUEController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':view ue_ecue')->only(['index','show']);

        $this->middleware(PermissionMiddleware::class . ':create ue_ecue')->only(['create','store']);
        $this->middleware(PermissionMiddleware::class . ':edit ue_ecue')->only(['edit','update']);
        $this->middleware(PermissionMiddleware::class . ':delete ue_ecue')->only('destroy');
    }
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
    $ue = UE::with('ecues')->findOrFail($id);

    $ecues = ECUE::all();

    return view('ue_ecue.associe', compact('ue', 'ecues'));
}

    /**
     * Enregistre une nouvelle association UE ↔ ECUE.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idUE' => 'required|exists:ues,id',
            'idECUE' => 'required|exists:e_c_u_e_s,id',
            'nbrHcours' => 'required|integer|min:0',
            'nbrHTD' => 'required|integer|min:0',
            'nbrHTPE' => 'required|integer|min:0',
            'crédits_ecue' => 'required|integer|min:0',

        ]);

        UE_UCUE::create($request->only([
            'idUE',
            'idECUE',
            'nbrHcours',
            'nbrHTD',
            'nbrHTPE',
            'crédits_ecue'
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
            'crédits_ecue' => 'required|integer|min:0',

        ]);

        $ue_ecue->update($request->only([
            'nbrHcours',
            'nbrHTD',
            'nbrHTPE',
            'crédits_ecue'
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
    $ue = UE::findOrFail($id);

 $request->validate([
    'idECUE' => [
        'required',
        'exists:e_c_u_e_s,id',
        Rule::unique('u_e__u_c_u_e_s')
            ->where(function ($query) use ($ue) {
                return $query->where('idUE', $ue->id);
            }),
    ],
    'nbrHcours' => 'required|integer|min:0',
    'nbrHTD' => 'required|integer|min:0',
    'nbrHTPE' => 'required|integer|min:0',
    'crédits_ecue' => 'required|integer|min:0',
]);
    UE_UCUE::create([
        'idUE' => $ue->id,
        'idECUE' => $request->idECUE,
        'nbrHcours' => $request->nbrHcours,
        'nbrHTD' => $request->nbrHTD,
        'nbrHTPE' => $request->nbrHTPE,
        'crédits_ecue' => $request->crédits_ecue,
    ]);

    return redirect()
        ->route('ue_ecue.index')
        ->with('success', 'Association UE/ECUE créée avec succès.');
}
}
