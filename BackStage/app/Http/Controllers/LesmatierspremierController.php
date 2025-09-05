<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\MatierePremiere;

class LesmatierspremierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $lesmatierspremiers = MatierePremiere::all();
        return response()->json(['data' => $lesmatierspremiers]);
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
            'Nom_Matière_Première' => 'required|string',
            'Description' => 'required|string',
        ]);

        $lesmatierspremier = MatierePremiere::create($validatedData);
        return response()->json(['message' => 'Matière première créée avec succès', 'data' => $lesmatierspremier], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $lesmatierspremier = MatierePremiere::findOrFail($id);
        return response()->json(['data' => $lesmatierspremier]);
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
            'Nom_Matière_Première' => 'required|string',
            'Description' => 'required|string',
        ]);

        $lesmatierspremier = MatierePremiere::findOrFail($id);
        $lesmatierspremier->update($validatedData);

        return response()->json(['message' => 'Matière première mise à jour avec succès', 'data' => $lesmatierspremier]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id_matiere_premiere)
    {
        $lesmatierspremier = MatierePremiere::findOrFail($id_matiere_premiere);
        $lesmatierspremier->delete();

        return response()->json(['message' => 'Matière première supprimée avec succès']);
    }
}

