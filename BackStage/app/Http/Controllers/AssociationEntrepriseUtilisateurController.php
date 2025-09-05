<?php

namespace App\Http\Controllers;
use App\Models\AssociationEntrepriseUtilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AssociationEntrepriseUtilisateurController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationEntrepriseUtilisateur::all();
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
            'id_utilisateur' => 'required|exists:utilisateur,id_utilisateur',
            'id_entreprise' => 'required|exists:entreprise,id_entreprise',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $association = AssociationEntrepriseUtilisateur::create([
            'id_utilisateur' => $request->input('id_utilisateur'),
            'id_entreprise' => $request->input('id_entreprise'),
        ]);

        return response()->json(['association' => $association], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AssociationEntrepriseUtilisateur  $association
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(AssociationEntrepriseUtilisateur $association)
    {
        return response()->json(['association' => $association]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AssociationEntrepriseUtilisateur  $association
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, AssociationEntrepriseUtilisateur $association)
    {
        $validator = Validator::make($request->all(), [
            'id_utilisateur' => 'required|exists:utilisateur,id_utilisateur',
            'id_entreprise' => 'required|exists:entreprise,id_entreprise',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $association->update([
            'id_utilisateur' => $request->input('id_utilisateur'),
            'id_entreprise' => $request->input('id_entreprise'),
        ]);

        return response()->json(['association' => $association]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AssociationEntrepriseUtilisateur  $association
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(AssociationEntrepriseUtilisateur $association)
    {
        $association->delete();
        return response()->json(['message' => 'Association deleted successfully']);
    }
}

