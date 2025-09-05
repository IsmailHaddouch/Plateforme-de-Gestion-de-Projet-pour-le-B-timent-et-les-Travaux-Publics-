<?php

namespace App\Http\Controllers;
use App\Models\MaterielInterne;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MaterielInterneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $materiels = MaterielInterne::all();
        return response()->json(['materiels' => $materiels]);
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
            'Nom_materiel' => 'required|string|max:255',
            'Quantité_materiel' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $materiel = MaterielInterne::create([
            'Nom_materiel' => $request->input('Nom_materiel'),
            'Quantité_materiel' => $request->input('Quantité_materiel'),
        ]);

        return response()->json(['materiel' => $materiel], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MaterielInterne  $materielInterne
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(MaterielInterne $materielInterne)
    {
        return response()->json(['materiel' => $materielInterne]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MaterielInterne  $materielInterne
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, MaterielInterne $materielInterne)
    {
        $validator = Validator::make($request->all(), [
            'Nom_materiel' => 'required|string|max:255',
            'Quantité_materiel' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $materielInterne->update([
            'Nom_materiel' => $request->input('Nom_materiel'),
            'Quantité_materiel' => $request->input('Quantité_materiel'),
        ]);

        return response()->json(['materiel' => $materielInterne]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MaterielInterne  $materielInterne
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(MaterielInterne $materielInterne)
    {
        $materielInterne->delete();
        return response()->json(['message' => 'Materiel deleted successfully']);
    }
}
