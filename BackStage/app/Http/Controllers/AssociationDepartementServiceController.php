<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssociationDepartementService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AssociationDepartementServiceController extends Controller
{
    /**
     * Affiche la liste des associations département-service.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationDepartementService::all();
        return response()->json(['data' => $associations]);
    }

    /**
     * Stocke une nouvelle association département-service dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_departement' => 'required|exists:departement,id_departement',
            'id_service' => 'required|exists:service,id_service',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationDepartementService::create($validator->validated());
        return response()->json(['message' => 'Association created successfully', 'data' => $association], 201);
    }

    /**
     * Affiche les détails d'une association département-service.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $association = AssociationDepartementService::findOrFail($id);
            return response()->json(['data' => $association]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Association not found'], 404);
        }
    }

    /**
     * Met à jour une association département-service dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_departement' => 'required|exists:departement,id_departement',
            'id_service' => 'required|exists:service,id_service',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            $association = AssociationDepartementService::findOrFail($id);
            $association->update($validator->validated());
            return response()->json(['message' => 'Association updated successfully', 'data' => $association]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Association not found'], 404);
        }
    }

    /**
     * Supprime une association département-service de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $association = AssociationDepartementService::findOrFail($id);
            $association->delete();
            return response()->json(['message' => 'Association deleted successfully']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Association not found'], 404);
        }
    }
}

