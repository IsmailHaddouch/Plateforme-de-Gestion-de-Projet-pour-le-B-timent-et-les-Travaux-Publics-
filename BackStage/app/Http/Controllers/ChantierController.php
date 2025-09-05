<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chantier;

class ChantierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $chantiers = Chantier::all();
        return response()->json(['data' => $chantiers]);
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
            'nom_chantier' => 'required|string',
            'adresse' => 'required|string',
            'Lat' => 'required|numeric',
            'Date_debut' => 'required|date',
            'Date_fin' => 'required|date',
            'budjet' => 'required|numeric',
        ]);

        $chantier = Chantier::create($validatedData);
        return response()->json(['message' => 'Chantier created successfully', 'data' => $chantier], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $chantier = Chantier::findOrFail($id);
        return response()->json(['data' => $chantier]);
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
            'nom_chantier' => 'required|string',
            'adresse' => 'required|string',
            'Lat' => 'required|numeric',
            'Date_debut' => 'required|date',
            'Date_fin' => 'required|date',
            'budjet' => 'required|numeric',
        ]);

        $chantier = Chantier::findOrFail($id);
        $chantier->update($validatedData);

        return response()->json(['message' => 'Chantier updated successfully', 'data' => $chantier]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $chantier = Chantier::findOrFail($id);
        $chantier->delete();

        return response()->json(['message' => 'Chantier deleted successfully']);
    }
}

