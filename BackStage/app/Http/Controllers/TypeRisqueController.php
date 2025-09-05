<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TypeRisque;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TypeRisqueController extends Controller
{
    /**
     * Affiche la liste des types de risque.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $types = TypeRisque::all();
        return response()->json(['data' => $types]);
    }

    /**
     * Stocke un nouveau type de risque dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom_type_risque' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $type = TypeRisque::create($validator->validated());
        return response()->json(['message' => 'Type de risque créé avec succès', 'data' => $type], 201);
    }

    /**
     * Affiche les détails d'un type de risque.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $type = TypeRisque::findOrFail($id);
            return response()->json(['data' => $type]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Type de risque non trouvé'], 404);
        }
    }

    /**
     * Met à jour un type de risque dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nom_type_risque' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            $type = TypeRisque::findOrFail($id);
            $type->update($validator->validated());
            return response()->json(['message' => 'Type de risque mis à jour avec succès', 'data' => $type]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Type de risque non trouvé'], 404);
        }
    }

    /**
     * Supprime un type de risque de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $type = TypeRisque::findOrFail($id);
            $type->delete();
            return response()->json(['message' => 'Type de risque supprimé avec succès']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Type de risque non trouvé'], 404);
        }
    }
}
