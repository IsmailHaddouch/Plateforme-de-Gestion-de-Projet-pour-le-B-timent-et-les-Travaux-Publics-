<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Departement;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DepartementController extends Controller
{
    /**
     * Affiche la liste des départements.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $departements = Departement::all();
        return response()->json(['data' => $departements]);
    }

    /**
     * Stocke un nouveau département dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom_departement' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $departement = Departement::create($validator->validated());
        return response()->json(['message' => 'Departement created successfully', 'data' => $departement], 201);
    }

    /**
     * Affiche les détails d'un département.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $departement = Departement::findOrFail($id);
            return response()->json(['data' => $departement]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Departement not found'], 404);
        }
    }

    /**
     * Met à jour un département dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nom_departement' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            $departement = Departement::findOrFail($id);
            $departement->update($validator->validated());
            return response()->json(['message' => 'Departement updated successfully', 'data' => $departement]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Departement not found'], 404);
        }
    }

    /**
     * Supprime un département de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $departement = Departement::findOrFail($id);
            $departement->delete();
            return response()->json(['message' => 'Departement deleted successfully']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Departement not found'], 404);
        }
    }
}
