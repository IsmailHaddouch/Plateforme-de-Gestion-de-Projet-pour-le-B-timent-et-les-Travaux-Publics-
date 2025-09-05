<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssociationChantierPolygon;

class AssociationChantierPolygonController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationChantierPolygon::all();
        return response()->json(['data' => $associations]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'chantier_id' => 'required|exists:chantier,id_chantier',
            'polygon_id' => 'required|exists:polygon,id_polygon',
        ]);

        $association = AssociationChantierPolygon::create($validatedData);
        return response()->json(['message' => 'Association created successfully', 'data' => $association], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $association = AssociationChantierPolygon::findOrFail($id);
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
        $validatedData = $request->validate([
            'chantier_id' => 'required|exists:chantier,id_chantier',
            'polygon_id' => 'required|exists:polygon,id_polygon',
        ]);

        $association = AssociationChantierPolygon::findOrFail($id);
        $association->update($validatedData);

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
        $association = AssociationChantierPolygon::findOrFail($id);
        $association->delete();

        return response()->json(['message' => 'Association deleted successfully']);
    }
}

