<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Employe;

class EmployeControler extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $employes = Employe::all();
        return response()->json(['data' => $employes]);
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
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'adresse' => 'required|string',
            'matricule' => 'required|string|unique:employe',
            'email' => 'required|email|unique:employe',
        ]);

        $employe = Employe::create($validatedData);
        return response()->json(['message' => 'Employé créé avec succès', 'data' => $employe], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $employe = Employe::findOrFail($id);
        return response()->json(['data' => $employe]);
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
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'adresse' => 'required|string',
            'matricule' => 'required|string|unique:employe,matricule,'.$id,
            'email' => 'required|email|unique:employe,email,'.$id,
        ]);

        $employe = Employe::findOrFail($id);
        $employe->update($validatedData);

        return response()->json(['message' => 'Employé mis à jour avec succès', 'data' => $employe]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $employe = Employe::findOrFail($id);
        $employe->delete();

        return response()->json(['message' => 'Employé supprimé avec succès']);
    }
}
