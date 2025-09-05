<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Asseniera;

class AssenieraController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $assenieras = Asseniera::all();
        return response()->json(['data' => $assenieras]);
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

        $asseniera = Asseniera::create($validatedData);
        return response()->json(['message' => 'Assignation créée avec succès', 'data' => $asseniera], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $asseniera = Asseniera::findOrFail($id);
        return response()->json(['data' => $asseniera]);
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

        $asseniera = Asseniera::findOrFail($id);
        $asseniera->update($validatedData);

        return response()->json(['message' => 'Assignation mise à jour avec succès', 'data' => $asseniera]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $asseniera = Asseniera::findOrFail($id);
        $asseniera->delete();

        return response()->json(['message' => 'Assignation supprimée avec succès']);
    }
}

