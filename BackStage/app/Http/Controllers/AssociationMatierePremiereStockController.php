<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\AssociationMatierePremiereStock;

class AssociationMatierePremiereStockController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationMatierePremiereStock::with('matierPremier','stock')->get();
        return response()->json(['data' => $associations]);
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
            'id_matiere_premiere' => 'required|exists:lesmatierspremier,id_matiere_premiere',
            'id_stock' => 'required|exists:stock,id_stock',
            'quantite' => 'required|integer',
            'Date_dentree' => 'required|date',
            'Date_sortie' => 'required|date',
        ]);

        $association = AssociationMatierePremiereStock::create($validatedData);
        return response()->json(['message' => 'Association créée avec succès', 'data' => $association], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $association = AssociationMatierePremiereStock::with('matierPremier','stock')->get();
        return response()->json(['data' => $association]);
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
            'id_matiere_premiere' => 'required|exists:lesmatierspremier,id',
            'id_stock' => 'required|exists:stock,id_stock',
            'quantite' => 'required|integer',
            'Date_dentrée' => 'required|date',
            'Date_sortie' => 'required|date',
        ]);

        $association = AssociationMatierePremiereStock::findOrFail($id);
        $association->update($validatedData);

        return response()->json(['message' => 'Association mise à jour avec succès', 'data' => $association]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($idS,$idM)
    {
        $association = AssociationMatierePremiereStock::where([
            ['id_stock', '=', $idS],
            ['id_matiere_premiere', '=', $idM] ]);
      
            $association->delete();

        return response()->json(['message' => 'Association supprimée avec succès']);
    }
}

