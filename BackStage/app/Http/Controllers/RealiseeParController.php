<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RealiseePar;
use App\Models\RapportAnalystique;
use App\Models\Utilisateur;

class RealiseeParController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $realisations = RealiseePar::with(['rapportAnalystique', 'utilisateur'])->get();
        return response()->json(['data' => $realisations]);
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
            'id_rapport_analystique' => 'required|exists:rapport_analystique,id_rapport_analystique',
            'id_utilisateur' => 'required|exists:utilisateur,id_utilisateur',
        ]);

        $realisation = RealiseePar::create($validatedData);
        return response()->json(['message' => 'Réalisé par créé avec succès', 'data' => $realisation], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $realisation = RealiseePar::with(['rapportAnalystique', 'utilisateur'])->findOrFail($id);
        return response()->json(['data' => $realisation]);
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
            'id_rapport_analystique' => 'required|exists:rapport_analystique,id_rapport_analystique',
            'id_utilisateur' => 'required|exists:utilisateur,id_utilisateur',
        ]);

        $realisation = RealiseePar::findOrFail($id);
        $realisation->update($validatedData);

        return response()->json(['message' => 'Réalisé par mis à jour avec succès', 'data' => $realisation]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $realisation = RealiseePar::findOrFail($id);
        $realisation->delete();

        return response()->json(['message' => 'Réalisé par supprimé avec succès']);
    }
}

