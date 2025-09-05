<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssociationRisqueTypeRisque;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AssociationRisqueTypeRisqueController extends Controller
{
    /**
     * Affiche la liste des associations risque-type_risque.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationRisqueTypeRisque::all();
        return response()->json(['data' => $associations]);
    }

    /**
     * Stocke une nouvelle association risque-type_risque dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_risque' => 'required|exists:risque,id_risque',
            'id_type_risque' => 'required|exists:type_risque,id_type_risque',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationRisqueTypeRisque::create($validator->validated());
        return response()->json(['message' => 'Association créée avec succès', 'data' => $association], 201);
    }

    /**
     * Affiche les détails d'une association risque-type_risque.
     *
     * @param  int  $id_risque
     * @param  int  $id_type_risque
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id_risque, $id_type_risque)
    {
        try {
            $association = AssociationRisqueTypeRisque::where('id_risque', $id_risque)
                ->where('id_type_risque', $id_type_risque)
                ->firstOrFail();
            return response()->json(['data' => $association]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Association non trouvée'], 404);
        }
    }

    /**
     * Supprime une association risque-type_risque de la base de données.
     *
     * @param  int  $id_risque
     * @param  int  $id_type_risque
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id_risque, $id_type_risque)
    {
        try {
            $association = AssociationRisqueTypeRisque::where('id_risque', $id_risque)
                ->where('id_type_risque', $id_type_risque)
                ->firstOrFail();
            $association->delete();
            return response()->json(['message' => 'Association supprimée avec succès']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Association non trouvée'], 404);
        }
    }
}
