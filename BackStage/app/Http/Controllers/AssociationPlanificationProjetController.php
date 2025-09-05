<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssociationPlanificationProjet;
use Illuminate\Support\Facades\Validator;

class AssociationPlanificationProjetController extends Controller
{
    public function index()
    {
        $associations = AssociationPlanificationProjet::all();
        return response()->json(['data' => $associations]);
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_planification' => 'required|exists:planification,id_planification',
            'id_projet' => 'required|exists:projet,id_projet',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $association = AssociationPlanificationProjet::create($validator->validated());
        return response()->json(['message' => 'Association created successfully', 'data' => $association], 201);
    }

    public function show($id)
    {
        $association = AssociationPlanificationProjet::findOrFail($id);
        return response()->json(['data' => $association]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_planification' => 'required|exists:planification,id_planification',
            'id_projet' => 'required|exists:projet,id_projet',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $association = AssociationPlanificationProjet::findOrFail($id);
        $association->update($validator->validated());

        return response()->json(['message' => 'Association updated successfully', 'data' => $association]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $association = AssociationPlanificationProjet::findOrFail($id);
        $association->delete();

        return response()->json(['message' => 'Association deleted successfully']);
    }
}

