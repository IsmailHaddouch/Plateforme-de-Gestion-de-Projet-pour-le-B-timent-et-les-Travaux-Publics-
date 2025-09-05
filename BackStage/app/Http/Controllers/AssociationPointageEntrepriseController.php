<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssociationPointageEntreprise;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AssociationPointageEntrepriseController extends Controller
{
    /**
     * Affiche la liste des associations pointage-entreprise.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationPointageEntreprise::all();
        return response()->json(['data' => $associations]);
    }

    /**
     * Stocke une nouvelle association pointage-entreprise dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_pointage' => 'required|exists:pointage,id_pointage',
            'id_entreprise' => 'required|exists:entreprise,id_entreprise',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationPointageEntreprise::create($validator->validated());
        return response()->json(['message' => 'Association created successfully', 'data' => $association], 201);
    }

    /**
     * Affiche les détails d'une association pointage-entreprise.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $association = AssociationPointageEntreprise::findOrFail($id);
            return response()->json(['data' => $association]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Association not found'], 404);
        }
    }

    /**
     * Met à jour une association pointage-entreprise dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_pointage' => 'required|exists:pointage,id_pointage',
            'id_entreprise' => 'required|exists:entreprise,id_entreprise',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            $association = AssociationPointageEntreprise::findOrFail($id);
            $association->update($validator->validated());
            return response()->json(['message' => 'Association updated successfully', 'data' => $association]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Association not found'], 404);
        }
    }

    /**
     * Supprime une association pointage-entreprise de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $association = AssociationPointageEntreprise::findOrFail($id);
            $association->delete();
            return response()->json(['message' => 'Association deleted successfully']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Association not found'], 404);
        }
    }
}

