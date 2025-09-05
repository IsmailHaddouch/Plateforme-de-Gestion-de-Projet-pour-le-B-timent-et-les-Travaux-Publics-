<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TypeDeConstruction;

class TypeDeConstructionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $types = TypeDeConstruction::all();
        return response()->json(['data' => $types]);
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
            'Nom_typeconst' => 'required|string',
        ]);

        $type = TypeDeConstruction::create($validatedData);
        return response()->json(['message' => 'Type de construction créé avec succès', 'data' => $type], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $type = TypeDeConstruction::findOrFail($id);
        return response()->json(['data' => $type]);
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
            'Nom_typeconst' => 'required|string',
        ]);

        $type = TypeDeConstruction::findOrFail($id);
        $type->update($validatedData);

        return response()->json(['message' => 'Type de construction mis à jour avec succès', 'data' => $type]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $type = TypeDeConstruction::findOrFail($id);
        $type->delete();

        return response()->json(['message' => 'Type de construction supprimé avec succès']);
    }
}
