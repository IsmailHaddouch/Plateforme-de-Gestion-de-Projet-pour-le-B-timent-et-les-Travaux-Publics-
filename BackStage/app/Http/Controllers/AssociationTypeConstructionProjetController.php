<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssociationTypeConstructionProjet;
use App\Models\TypeConstruction;
use App\Models\Projet;

class AssociationTypeConstructionProjetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationTypeConstructionProjet::with(['typeConstruction', 'projet'])->get();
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
            'id_typeconst' => 'required|exists:typedeconstruction,id_typeconst',
            'id_projet' => 'required|exists:projet,id_projet',
        ]);

        $association = AssociationTypeConstructionProjet::create($validatedData);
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
        $association = AssociationTypeConstructionProjet::with(['typeConstruction', 'projet'])->findOrFail($id);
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
            'id_type_construction' => 'required|exists:typedeconstruction,id_typeconst',
            'id_projet' => 'required|exists:projet,id_projet',
        ]);

        $association = AssociationTypeConstructionProjet::findOrFail($id);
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
        $association = AssociationTypeConstructionProjet::findOrFail($id);
        $association->delete();

        return response()->json(['message' => 'Association supprimée avec succès']);
    }
}
