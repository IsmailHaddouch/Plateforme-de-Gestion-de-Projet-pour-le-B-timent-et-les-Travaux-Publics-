<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Planification;
use Illuminate\Support\Facades\Validator;

class PlanificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $planifications = Planification::all();
        return response()->json(['data' => $planifications]);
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
            'delais' => 'required|integer',
            'budget_planification' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $planification = Planification::create($validator->validated());
        return response()->json(['message' => 'Planification created successfully', 'data' => $planification], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $planification = Planification::findOrFail($id);
        return response()->json(['data' => $planification]);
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
        $validator = Validator::make($request->all(), [
            'delais' => 'required|integer',
            'budget_planification' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $planification = Planification::findOrFail($id);
        $planification->update($validator->validated());

        return response()->json(['message' => 'Planification updated successfully', 'data' => $planification]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $planification = Planification::findOrFail($id);
        $planification->delete();

        return response()->json(['message' => 'Planification deleted successfully']);
    }
}

