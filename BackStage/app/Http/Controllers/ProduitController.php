<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Produit;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $produits = Produit::with('fournisseur')->get();
        return response()->json(['data' => $produits]);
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
            'id_fournisseur' => 'required|exists:fournisseurs,id_fournisseur',
            'nom_produit' => 'required|string',
            'description' => 'required|string',
        ]);

        $produit = Produit::create($validatedData);
        return response()->json(['message' => 'Produit créé avec succès', 'data' => $produit], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $produit = Produit::findOrFail($id);
        return response()->json(['data' => $produit]);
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
            'id_fournisseur' => 'required|exists:fournisseurs,id_fournisseur',
            'nom_produit' => 'required|string',
            'description' => 'required|string',
        ]);

        $produit = Produit::findOrFail($id);
        $produit->update($validatedData);

        return response()->json(['message' => 'Produit mis à jour avec succès', 'data' => $produit]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $produit = Produit::findOrFail($id);
        $produit->delete();

        return response()->json(['message' => 'Produit supprimé avec succès']);
    }
}
