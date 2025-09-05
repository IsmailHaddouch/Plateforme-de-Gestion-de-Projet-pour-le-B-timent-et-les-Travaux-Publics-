<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stage;

class StageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $stages = Stage::all();
        return response()->json(['data' => $stages]);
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
            'Stage_Name' => 'required|string|max:255',
            'Description' => 'required|string|max:255',
            'Couleur' => 'required|string|max:255',
            'Date_debut' => 'required|date',
            'Date_fin' => 'required|date|after_or_equal:Date_debut',
        ]);

        $stage = Stage::create($validatedData);
        return response()->json(['message' => 'Stage créé avec succès', 'data' => $stage], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $stage = Stage::findOrFail($id);
        return response()->json(['data' => $stage]);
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
            'Stage_Name' => 'required|string|max:255',
            'Description' => 'required|string|max:255',
            'Couleur' => 'required|string|max:255',
            'Date_debut' => 'required|date',
            'Date_fin' => 'required|date|after_or_equal:Date_debut',
        ]);

        $stage = Stage::findOrFail($id);
        $stage->update($validatedData);

        return response()->json(['message' => 'Stage mis à jour avec succès', 'data' => $stage]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $stage = Stage::findOrFail($id);
        $stage->delete();

        return response()->json(['message' => 'Stage supprimé avec succès']);
    }
}

