<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ValiderPar;

class ValiderParController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $validations = ValiderPar::all();
        return response()->json(['data' => $validations]);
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

        $validation = ValiderPar::create($validatedData);
        return response()->json(['message' => 'Validation créée avec succès', 'data' => $validation], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $validation = ValiderPar::findOrFail($id);
        return response()->json(['data' => $validation]);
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

        $validation = ValiderPar::findOrFail($id);
        $validation->update($validatedData);

        return response()->json(['message' => 'Validation mise à jour avec succès', 'data' => $validation]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $validation = ValiderPar::findOrFail($id);
        $validation->delete();

        return response()->json(['message' => 'Validation supprimée avec succès']);
    }
}

