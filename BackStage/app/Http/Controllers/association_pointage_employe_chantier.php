<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssociationPointageEmployeChantier;
use App\Models\Pointage;
use App\Models\Employe;
use App\Models\Chantier;

class AssociationPointageEmployeChantierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationPointageEmployeChantier::with(['pointage', 'employe', 'chantier'])->get();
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
            'id_pointage' => 'required|exists:pointage,id_pointage',
            'id_employe' => 'required|exists:employe,id_employe',
            'id_chantier' => 'required|exists:chantier,id_chantier',
        ]);

        $association = AssociationPointageEmployeChantier::create($validatedData);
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
        $association = AssociationPointageEmployeChantier::with(['pointage', 'employe', 'chantier'])->findOrFail($id);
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
            'id_pointage' => 'required|exists:pointage,id_pointage',
            'id_employe' => 'required|exists:employe,id_employe',
            'id_chantier' => 'required|exists:chantier,id_chantier',
        ]);

        $association = AssociationPointageEmployeChantier::findOrFail($id);
        $association->update($validatedData);

        return response()->json(['message' => 'Association mise à jour avec succès', 'data' => $association]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $association = AssociationPointageEmployeChantier::findOrFail($id);
        $association->delete();

        return response()->json(['message' => 'Association supprimée avec succès']);
    }
}

