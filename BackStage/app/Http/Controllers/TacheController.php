<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tache;

class TacheController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $taches = Tache::with('assenieras.utilisateur', 'assignerPars.utilisateur', 'validerPars.utilisateur')->get();
        return response()->json(['data' => $taches]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom_tache' => 'required|string',
            'description_tache' => 'nullable|string',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'durée_tache' => 'nullable|string',
        ]);

        $tache = Tache::create($validatedData);
        return response()->json(['message' => 'Tâche créée avec succès', 'data' => $tache], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $tache = Tache::findOrFail($id);
        return response()->json(['data' => $tache]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nom_tache' => 'required|string',
            'description_tache' => 'nullable|string',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'durée_tache' => 'nullable|string',
        ]);

        $tache = Tache::findOrFail($id);
        $tache->update($validatedData);

        return response()->json(['message' => 'Tâche mise à jour avec succès', 'data' => $tache]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $tache = Tache::findOrFail($id);
        $tache->delete();

        return response()->json(['message' => 'Tâche supprimée avec succès']);
    }
}
