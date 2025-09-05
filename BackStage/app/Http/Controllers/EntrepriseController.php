<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EntrepriseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $entreprises = Entreprise::all();
        return response()->json(['entreprises' => $entreprises]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required|string|max:255',
            'mot_de_pass' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $entreprise = Entreprise::create([
            'login' => $request->input('login'),
            'mot_de_pass' => bcrypt($request->input('mot_de_pass')), // Hasher le mot de passe
        ]);

        return response()->json(['entreprise' => $entreprise], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Entreprise  $entreprise
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Entreprise $entreprise)
    {
        return response()->json(['entreprise' => $entreprise]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Entreprise  $entreprise
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Entreprise $entreprise)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required|string|max:255',
            'mot_de_pass' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $entreprise->update([
            'login' => $request->input('login'),
            'mot_de_pass' => bcrypt($request->input('mot_de_pass')), // Hasher le mot de passe
        ]);

        return response()->json(['entreprise' => $entreprise]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Entreprise  $entreprise
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Entreprise $entreprise)
    {
        $entreprise->delete();
        return response()->json(['message' => 'Entreprise deleted successfully']);
    }
}

