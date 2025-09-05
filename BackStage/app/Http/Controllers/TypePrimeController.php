<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\TypePrime;

class TypePrimeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $typesPrimes = TypePrime::all();
        return response()->json(['data' => $typesPrimes]);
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
            'nom_type_prime' => 'required|string|max:255',
        ]);

        $typePrime = TypePrime::create($validatedData);
        return response()->json(['message' => 'Type de prime créé avec succès', 'data' => $typePrime], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $typePrime = TypePrime::findOrFail($id);
        return response()->json(['data' => $typePrime]);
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
            'nom_type_prime' => 'required|string|max:255',
        ]);

        $typePrime = TypePrime::findOrFail($id);
        $typePrime->update($validatedData);

        return response()->json(['message' => 'Type de prime mis à jour avec succès', 'data' => $typePrime]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $typePrime = TypePrime::findOrFail($id);
        $typePrime->delete();

        return response()->json(['message' => 'Type de prime supprimé avec succès']);
    }
}
