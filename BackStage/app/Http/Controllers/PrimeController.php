<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prime;
use App\Models\TypePrime;

class PrimeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $primes = Prime::with('typePrime')->get();
        return response()->json(['data' => $primes]);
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
            'id_type_prime' => 'required|exists:type_prime,id_type_prime',
            'nom_prime' => 'required|string',
            'montant' => 'required|numeric',
        ]);

        $prime = Prime::create($validatedData);
        return response()->json(['message' => 'Prime créée avec succès', 'data' => $prime], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $prime = Prime::with('typePrime')->findOrFail($id);
        return response()->json(['data' => $prime]);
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
            'id_type_prime' => 'required|exists:type_prime,id_type_prime',
            'nom_prime' => 'required|string',
            'montant' => 'required|numeric',
        ]);

        $prime = Prime::findOrFail($id);
        $prime->update($validatedData);

        return response()->json(['message' => 'Prime mise à jour avec succès', 'data' => $prime]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $prime = Prime::findOrFail($id);
        $prime->delete();

        return response()->json(['message' => 'Prime supprimée avec succès']);
    }
}

