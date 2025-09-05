<?php

namespace App\Http\Controllers;

use App\Models\AssociationFournisseurEntreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AssociationFournisseurEntrepriseController extends Controller
{
    /**
     * Affiche la liste des associations fournisseur-entreprise.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $associations = AssociationFournisseurEntreprise::all();
        return response()->json(['associations' => $associations], 200);
    }

    /**
     * Stocke une nouvelle association fournisseur-entreprise dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fournisseur_id' => 'required|exists:fournisseurs,id_fournisseur',
            'entreprise_id' => 'required|exists:entreprise,id_entreprise',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationFournisseurEntreprise::create($request->all());
        return response()->json(['association' => $association], 201);
    }

    /**
     * Affiche les détails d'une association fournisseur-entreprise.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $association = AssociationFournisseurEntreprise::findOrFail($id);
        return response()->json(['association' => $association], 200);
    }

    /**
     * Met à jour une association fournisseur-entreprise dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'entreprise_id' => 'required|exists:entreprises,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationFournisseurEntreprise::findOrFail($id);
        $association->update($request->all());
        return response()->json(['association' => $association], 200);
    }

    /**
     * Supprime une association fournisseur-entreprise de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $association = AssociationFournisseurEntreprise::findOrFail($id);
        $association->delete();
        return response()->json(['message' => 'Association supprimée avec succès.'], 200);
    }
}

