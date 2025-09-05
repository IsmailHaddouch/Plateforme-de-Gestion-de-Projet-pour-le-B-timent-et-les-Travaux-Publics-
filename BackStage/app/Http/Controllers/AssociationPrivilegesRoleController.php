<?php

namespace App\Http\Controllers;

use App\Models\AssociationPrivilegesRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AssociationPrivilegesRoleController extends Controller
{
    /**
     * Affiche la liste des associations de privilèges et de rôles.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $associations = AssociationPrivilegesRole::with('role', 'privilege')->get();
        return response()->json(['associations' => $associations], 200);
    }

    /**
     * Stocke une nouvelle association de privilège et de rôle dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_privilege' => 'required|integer',
            'id_role' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationPrivilegesRole::create($request->all());
        return response()->json(['association' => $association], 201);
    }

    /**
     * Affiche les détails d'une association de privilège et de rôle.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $association = AssociationPrivilegesRole::with(['role', 'privileges'])->get();
        return response()->json(['association' => $association], 200);
    }

    /**
     * Met à jour une association de privilège et de rôle dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_privilege' => 'required|integer',
            'id_role' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $association = AssociationPrivilegesRole::findOrFail($id);
        $association->update($request->all());
        return response()->json(['association' => $association], 200);
    }

    /**
     * Supprime une association de privilège et de rôle de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($idP,$idR)
    {
        $association = AssociationPrivilegesRole::where([
            ['id_privilege', '=', $idP],
            ['id_role', '=', $idR] ]);
      
            $association->delete();

        $association->delete();
        return response()->json(['message' => 'Association supprimée avec succès.'], 200);
    }
}

