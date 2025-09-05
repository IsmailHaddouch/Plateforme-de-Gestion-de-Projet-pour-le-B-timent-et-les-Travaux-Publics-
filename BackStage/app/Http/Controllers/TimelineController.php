<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Timeline;
use Illuminate\Validation\Rule;

class TimelineController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $timelines = Timeline::with("projet","stage")->get();
        return response()->json(['data' => $timelines]);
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
            'id_Stage' => 'required|exists:stage,id_Stage',
            'id_projet' => 'required|exists:projet,id_projet',
            'Date_debut' => 'required|date',
            'date_estimation' => 'required|date',
            'Date_fin' => 'required|date',
        ]);

        $timeline = Timeline::create($validatedData);   
        return response()->json(['message' => 'Timeline créée avec succès', 'data' => $timeline], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $timeline = Timeline::findOrFail($id);
        return response()->json(['data' => $timeline]);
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
            'id_Stage' => 'required|exists:stage,id_Stage',
            'id_projet' => 'required|exists:projet,id_projet',
            'Date_debut' => 'required|date',
            'date_déstimation de finition' => 'required|date',
            'Date_fin' => 'required|date',
        ]);

        $timeline = Timeline::findOrFail($id);
        $timeline->update($validatedData);

        return response()->json(['message' => 'Timeline mise à jour avec succès', 'data' => $timeline]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $timeline = Timeline::findOrFail($id);
        $timeline->delete();

        return response()->json(['message' => 'Timeline supprimée avec succès']);
    }
}

