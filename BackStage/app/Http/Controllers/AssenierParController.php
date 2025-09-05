<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssignerPar;

class AssenierParController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $asseniers = AssignerPar::all();
        return response()->json(['data' => $asseniers]);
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
            'id_utilisateur' => 'required|exists:utilisateur,id_utilisateur',
            'id_tache' => 'required|exists:tache,id_tache',
        ]);

        $assenier = AssignerPar::create($validatedData);
        return response()->json(['message' => 'Assignation créée avec succès', 'data' => $assenier], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $assenier = AssignerPar::findOrFail($id);
        return response()->json(['data' => $assenier]);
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
            'id_utilisateur' => 'required|exists:utilisateur,id_utilisateur',
            'id_tache' => 'required|exists:tache,id_tache',
        ]);

        $assenier = AssignerPar::findOrFail($id);
        $assenier->update($validatedData);

        return response()->json(['message' => 'Assignation mise à jour avec succès', 'data' => $assenier]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $assenier = AssignerPar::findOrFail($id);
        $assenier->delete();

        return response()->json(['message' => 'Assignation supprimée avec succès']);
    }
}
