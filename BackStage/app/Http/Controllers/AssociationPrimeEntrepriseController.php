<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssociationPrimeEntreprise;
use App\Models\Prime;
use App\Models\Entreprise;

class AssociationPrimeEntrepriseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $associations = AssociationPrimeEntreprise::with(['prime', 'entreprise'])->get();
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
            'id_prime' => 'required|exists:prime,id_prime',
            'id_entreprise' => 'required|exists:entreprise,id_entreprise',
        ]);

        $association = AssociationPrimeEntreprise::create($validatedData);
        return response()->json(['message' => 'Association créée avec succès', 'data' => $association], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $association = AssociationPrimeEntreprise::with(['prime', 'entreprise'])->findOrFail($id);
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
            'id_prime' => 'required|exists:prime,id_prime',
            'id_entreprise' => 'required|exists:entreprise,id_entreprise',
        ]);

        $association = AssociationPrimeEntreprise::findOrFail($id);
        $association->update($validatedData);

        return response()->json(['message' => 'Association mise à jour avec succès', 'data' => $association]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $association = AssociationPrimeEntreprise::findOrFail($id);
        $association->delete();

        return response()->json(['message' => 'Association supprimée avec succès']);
    }
}

