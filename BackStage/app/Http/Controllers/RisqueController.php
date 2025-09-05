<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Risque;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class RisqueController extends Controller
{
    /**
     * Affiche la liste des risques.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $risques = Risque::all();
        return response()->json(['data' => $risques]);
    }

    /**
     * Stocke un nouveau risque dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom_risque' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $risque = Risque::create($validator->validated());
        return response()->json(['message' => 'Risque créé avec succès', 'data' => $risque], 201);
    }

    /**
     * Affiche les détails d'un risque.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $risque = Risque::findOrFail($id);
            return response()->json(['data' => $risque]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Risque non trouvé'], 404);
        }
    }

    /**
     * Met à jour un risque dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nom_risque' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            $risque = Risque::findOrFail($id);
            $risque->update($validator->validated());
            return response()->json(['message' => 'Risque mis à jour avec succès', 'data' => $risque]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Risque non trouvé'], 404);
        }
    }

    /**
     * Supprime un risque de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $risque = Risque::findOrFail($id);
            $risque->delete();
            return response()->json(['message' => 'Risque supprimé avec succès']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Risque non trouvé'], 404);
        }
    }
}

