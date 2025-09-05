<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coordonees;

class CoordoneesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $coordonees = Coordonees::all();
        return response()->json(['data' => $coordonees]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // $validatedData = $request->validate([
        //     'latlngs' => 'required|string',
        //                 'type'=>'requires|string'

        // ]);

        $coordonees = Coordonees::create($request->all());
        return response()->json(['message' => 'Coordonnées créées avec succès', 'data' => $coordonees], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $coordonees = Coordonees::findOrFail($id);
        return response()->json(['data' => $coordonees]);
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
            'latlngs' => 'required|string',
            'type'=>'requires|string'
        ]);

        $coordonees = Coordonees::findOrFail($id);
        $coordonees->update($validatedData);

        return response()->json(['message' => 'Coordonnées mises à jour avec succès', 'data' => $coordonees]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $coordonees = Coordonees::findOrFail($id);
        $coordonees->delete();

        return response()->json(['message' => 'Coordonnées supprimées avec succès']);
    }
}

