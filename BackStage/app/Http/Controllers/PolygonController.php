<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Polygon;

class PolygonController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $polygons = Polygon::all();
        return response()->json(['data' => $polygons]);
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
            'color' => 'required|string',
            'nom' => 'required|string',
        ]);

        $polygon = Polygon::create($validatedData);
        return response()->json(['message' => 'Polygon created successfully', 'data' => $polygon], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $polygon = Polygon::findOrFail($id);
        return response()->json(['data' => $polygon]);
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
            'color' => 'required|string',
            'nom' => 'required|string',
        ]);

        $polygon = Polygon::findOrFail($id);
        $polygon->update($validatedData);

        return response()->json(['message' => 'Polygon updated successfully', 'data' => $polygon]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $polygon = Polygon::findOrFail($id);
        $polygon->delete();

        return response()->json(['message' => 'Polygon deleted successfully']);
    }
}

