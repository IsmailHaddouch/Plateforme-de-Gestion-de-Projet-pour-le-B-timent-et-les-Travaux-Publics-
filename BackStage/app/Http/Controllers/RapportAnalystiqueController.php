<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RapportAnalystique;

class RapportAnalystiqueController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $rapports = RapportAnalystique::all();
        return response()->json(['data' => $rapports]);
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
            'fichier_rapport_analystique' => 'required|string',
            'rubrique_rapport_analystique' => 'required|string',
            'date_rapport_analystique' => 'required|date',
        ]);

        $rapport = RapportAnalystique::create($validatedData);
        return response()->json(['message' => 'Rapport créé avec succès', 'data' => $rapport], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $rapport = RapportAnalystique::findOrFail($id);
        return response()->json(['data' => $rapport]);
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
            'fichier_rapport_analystique' => 'required|string',
            'rubrique_rapport_analystique' => 'required|string',
            'date_rapport_analystique' => 'required|date',
        ]);

        $rapport = RapportAnalystique::findOrFail($id);
        $rapport->update($validatedData);

        return response()->json(['message' => 'Rapport mis à jour avec succès', 'data' => $rapport]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $rapport = RapportAnalystique::findOrFail($id);
        $rapport->delete();

        return response()->json(['message' => 'Rapport supprimé avec succès']);
    }
}

