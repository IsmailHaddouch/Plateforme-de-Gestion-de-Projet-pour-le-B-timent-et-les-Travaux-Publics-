<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pointage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PointageController extends Controller
{
   public function index()
{
    // Récupère tous les pointages sans relation
    $pointages = Pointage::all();
    return response()->json(['data' => $pointages]);
}

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date_pointage' => 'required|date',
  'nom_chantier' => 'required|string'        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $pointage = Pointage::create($validator->validated());
        return response()->json(['message' => 'Pointage created successfully', 'data' => $pointage], 201);
    }

    public function destroy($id)
    {
        try {
            $pointage = Pointage::findOrFail($id);
            $pointage->delete();
            return response()->json(['message' => 'Pointage deleted successfully']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Pointage not found'], 404);
        }
    }
}
