<?php

namespace App\Http\Controllers;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\Routing\Controller;
use App\Models\ecue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
class ECUEController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':view ecue')->only(['index','show']);

        $this->middleware(PermissionMiddleware::class . ':create ecue')->only(['create','store']);
        $this->middleware(PermissionMiddleware::class . ':edit ecue')->only(['edit','update']);
        $this->middleware(PermissionMiddleware::class . ':delete ecue')->only('destroy');
    }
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

        $request->validate([
            'nom' => 'required|string|max:255',
            'référence' => 'required|string|max:255',
        ]);

        ECUE::create([
            'nom' => $request->nom,
            'référence' => $request->référence,
        ]);

        return redirect()
            ->route('ecue.index')
            ->with('success', 'L\'ECUE a été créée avec succès');

    } catch (ValidationException $e) {
        throw $e; // laisse Laravel gérer les erreurs de validation

    } catch (\Exception $e) {

        return redirect()
            ->back()
            ->with('error', 'Une erreur est survenue lors de la création de l\'ECUE');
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
            'référence' => 'required|string|max:255',

             ]);
        
        $ecue->update($request->only(['nom', 'référence']));
        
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
