<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssociationTypedocumentEntreprise;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AssociationTypedocumentEntrepriseController extends Controller
{
    /**
     * Affiche la liste des associations Typedocument-Entreprise.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationTypedocumentEntreprise::all();
        return response()->json(['data' => $associations]);
    }

    /**
     * Stocke une nouvelle association Typedocument-Entreprise dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_typedocument' => 'required|exists:typedocument,id_typedocument',
            'id_entreprise' => 'required|exists:entreprise,id_entreprise',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationTypedocumentEntreprise::create($validator->validated());
        return response()->json(['message' => 'Association created successfully', 'data' => $association], 201);
    }

    /**
     * Affiche les détails d'une association Typedocument-Entreprise.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $association = AssociationTypedocumentEntreprise::findOrFail($id);
            return response()->json(['data' => $association]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Association not found'], 404);
        }
    }

    /**
     * Met à jour une association Typedocument-Entreprise dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_typedocument' => 'required|exists:typedocument,id_typedocument',
            'id_entreprise' => 'required|exists:entreprise,id_entreprise',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            $association = AssociationTypedocumentEntreprise::findOrFail($id);
            $association->update($validator->validated());
            return response()->json(['message' => 'Association updated successfully', 'data' => $association]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Association not found'], 404);
        }
    }

    /**
     * Supprime une association Typedocument-Entreprise de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $association = AssociationTypedocumentEntreprise::findOrFail($id);
            $association->delete();
            return response()->json(['message' => 'Association deleted successfully']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Association not found'], 404);
        }
    }
}
