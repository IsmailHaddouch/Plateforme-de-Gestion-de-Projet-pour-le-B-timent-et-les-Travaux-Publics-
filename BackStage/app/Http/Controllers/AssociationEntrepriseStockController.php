<?php

namespace App\Http\Controllers;

use App\Models\AssociationEntrepriseStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AssociationEntrepriseStockController extends Controller
{
    /**
     * Affiche la liste des associations entreprise-stock.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $associations = AssociationEntrepriseStock::all();
        return response()->json(['associations' => $associations], 200);
    }

    /**
     * Stocke une nouvelle association entreprise-stock dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_entreprise' => 'required|exists:entreprise,id_entreprise',
            'id_stock' => 'required|exists:stock,id_stock',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationEntrepriseStock::create($request->all());
        return response()->json(['association' => $association], 201);
    }

    /**
     * Affiche les détails d'une association entreprise-stock.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $association = AssociationEntrepriseStock::findOrFail($id);
        return response()->json(['association' => $association], 200);
    }

    /**
     * Met à jour une association entreprise-stock dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_entreprise' => 'required|exists:entreprises,id',
            'id_stock' => 'required|exists:stock,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationEntrepriseStock::findOrFail($id);
        $association->update($request->all());
        return response()->json(['association' => $association], 200);
    }

    /**
     * Supprime une association entreprise-stock de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $association = AssociationEntrepriseStock::findOrFail($id);
        $association->delete();
        return response()->json(['message' => 'Association supprimée avec succès.'], 200);
    }
}

