<?php

namespace App\Http\Controllers;

use App\Models\Privilege;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PrivilegeController extends Controller
{
    /**
     * Affiche la liste des privilèges.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $privileges = Privilege::all();
        return response()->json(['privileges' => $privileges], 200);
    }

    /**
     * Stocke un nouveau privilège dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'permission' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $privilege = Privilege::create($request->all());
        return response()->json(['privilege' => $privilege], 201);
    }

    /**
     * Affiche les détails d'un privilège.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $privilege = Privilege::findOrFail($id);
        return response()->json(['privilege' => $privilege], 200);
    }

    /**
     * Met à jour un privilège dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'permission' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $privilege = Privilege::findOrFail($id);
        $privilege->update($request->all());
        return response()->json(['privilege' => $privilege], 200);
    }

    /**
     * Supprime un privilège de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $privilege = Privilege::findOrFail($id);
        $privilege->delete();
        return response()->json(['message' => 'Privilège supprimé avec succès.'], 200);
    }
}

