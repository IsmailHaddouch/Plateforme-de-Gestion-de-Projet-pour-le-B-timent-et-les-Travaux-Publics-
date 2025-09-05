<?php

namespace App\Http\Controllers;
use App\Models\AssociationEntrepriseMateriel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AssociationEntrepriseMaterielController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationEntrepriseMateriel::all();
        return response()->json(['associations' => $associations]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_materiel' => 'required|exists:materiel_interne,id_materiel',
            'id_entreprise' => 'required|exists:entreprise,id_entreprise',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $association = AssociationEntrepriseMateriel::create([
            'id_materiel' => $request->input('id_materiel'),
            'id_entreprise' => $request->input('id_entreprise'),
        ]);

        return response()->json(['association' => $association], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AssociationEntrepriseMateriel  $association
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(AssociationEntrepriseMateriel $association)
    {
        return response()->json(['association' => $association]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AssociationEntrepriseMateriel  $association
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, AssociationEntrepriseMateriel $association)
    {
        $validator = Validator::make($request->all(), [
            'id_materiel' => 'required|exists:materiel_interne,id_materiel',
            'id_entreprise' => 'required|exists:entreprise,id_entreprise',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $association->update([
            'id_materiel' => $request->input('id_materiel'),
            'id_entreprise' => $request->input('id_entreprise'),
        ]);

        return response()->json(['association' => $association]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AssociationEntrepriseMateriel  $association
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(AssociationEntrepriseMateriel $association)
    {
        $association->delete();
        return response()->json(['message' => 'Association deleted successfully']);
    }
}

