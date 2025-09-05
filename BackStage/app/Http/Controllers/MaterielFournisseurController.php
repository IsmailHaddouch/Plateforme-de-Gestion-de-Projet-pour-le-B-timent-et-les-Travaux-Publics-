<?php

namespace App\Http\Controllers;

use App\Models\MaterielFournisseur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MaterielFournisseurController extends Controller
{
    /**
     * Affiche la liste des matériels fournisseurs.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $materiels = MaterielFournisseur::all();
        return response()->json(['materiels' => $materiels], 200);
    }

    /**
     * Stocke un nouveau matériel fournisseur dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom_materiel' => 'required|string|max:255',
            'quantité_materiel' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $materiel = MaterielFournisseur::create($request->all());
        return response()->json(['materiel' => $materiel], 201);
    }

    /**
     * Affiche les détails d'un matériel fournisseur.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $materiel = MaterielFournisseur::findOrFail($id);
        return response()->json(['materiel' => $materiel], 200);
    }

    /**
     * Met à jour un matériel fournisseur dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nom_materiel' => 'required|string|max:255',
            'quantité_materiel' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $materiel = MaterielFournisseur::findOrFail($id);
        $materiel->update($request->all());
        return response()->json(['materiel' => $materiel], 200);
    }

    /**
     * Supprime un matériel fournisseur de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $materiel = MaterielFournisseur::findOrFail($id);
        $materiel->delete();
        return response()->json(['message' => 'Matériel supprimé avec succès.'], 200);
    }
}

