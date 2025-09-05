<?php

namespace App\Http\Controllers;

use App\Models\AssociationMaterielFournisseur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AssociationMaterielFournisseurController extends Controller
{
    /**
     * Affiche la liste des associations matériel-fournisseur.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $associations = AssociationMaterielFournisseur::all();
        return response()->json(['associations' => $associations], 200);
    }

    /**
     * Stocke une nouvelle association matériel-fournisseur dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'materiel_id' => 'required|exists:materiel_fournisseur,id_materiel',
            'fournisseur_id' => 'required|exists:fournisseurs,id_fournisseur',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationMaterielFournisseur::create($request->all());
        return response()->json(['association' => $association], 201);
    }

    /**
     * Affiche les détails d'une association matériel-fournisseur.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $association = AssociationMaterielFournisseur::findOrFail($id);
        return response()->json(['association' => $association], 200);
    }

    /**
     * Met à jour une association matériel-fournisseur dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'materiel_id' => 'required|exists:materiels,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationMaterielFournisseur::findOrFail($id);
        $association->update($request->all());
        return response()->json(['association' => $association], 200);
    }

    /**
     * Supprime une association matériel-fournisseur de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $association = AssociationMaterielFournisseur::findOrFail($id);
        $association->delete();
        return response()->json(['message' => 'Association supprimée avec succès.'], 200);
    }
}

