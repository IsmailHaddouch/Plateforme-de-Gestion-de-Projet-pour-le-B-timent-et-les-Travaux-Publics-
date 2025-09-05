<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SousTypeDeConstruction;

class SousTypeDeConstructionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $sousTypes = SousTypeDeConstruction::all();
        return response()->json(['data' => $sousTypes]);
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
            'nom_st_constr' => 'required|string',
            'Descripsion' => 'required|string',
        ]);

        $sousType = SousTypeDeConstruction::create($validatedData);
        return response()->json(['message' => 'Sous type de construction créé avec succès', 'data' => $sousType], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $sousType = SousTypeDeConstruction::findOrFail($id);
        return response()->json(['data' => $sousType]);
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
            'nom_st_constr' => 'required|string',
            'Descripsion' => 'required|string',
        ]);

        $sousType = SousTypeDeConstruction::findOrFail($id);
        $sousType->update($validatedData);

        return response()->json(['message' => 'Sous type de construction mis à jour avec succès', 'data' => $sousType]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $sousType = SousTypeDeConstruction::findOrFail($id);
        $sousType->delete();

        return response()->json(['message' => 'Sous type de construction supprimé avec succès']);
    }
}
