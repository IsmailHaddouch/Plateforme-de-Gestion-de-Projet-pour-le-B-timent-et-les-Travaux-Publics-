<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\AssociationEchantierEmploye;

class AssociationEchantierEmployeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationEchantierEmploye::with('echantier','employe')->get();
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
            'id_chantier' => 'required|exists:chantier,id_chantier',
            'id_employe' => 'required|exists:employe,id_employe',
        ]);

        $association = AssociationEchantierEmploye::create($validatedData);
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
        $association = AssociationEchantierEmploye::findOrFail($id);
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
            'id_echantier' => 'required|exists:echantier,id',
            'id_employe' => 'required|exists:employes,id',
        ]);

        $association = AssociationEchantierEmploye::findOrFail($id);
        $association->update($validatedData);

        return response()->json(['message' => 'Association mise à jour avec succès', 'data' => $association]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($idch,$idep)
    {
        $association = AssociationEchantierEmploye::where([
            ['id_chantier', '=', $idch],
            ['id_employe', '=', $idep] ]);
        $association->delete();

        return response()->json(['message' => 'Association supprimée avec succès']);
    }
}

