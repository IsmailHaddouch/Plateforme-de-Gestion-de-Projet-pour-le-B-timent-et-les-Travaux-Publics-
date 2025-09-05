<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Typedocument;

class TypedocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $typedocuments = Typedocument::all();
        return response()->json(['data' => $typedocuments]);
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
            'typedocument' => 'required|string',
        ]);

        $typedocument = Typedocument::create($validatedData);
        return response()->json(['message' => 'Typedocument created successfully', 'data' => $typedocument], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $typedocument = Typedocument::findOrFail($id);
        return response()->json(['data' => $typedocument]);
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
            'typedocument' => 'required|string',
        ]);

        $typedocument = Typedocument::findOrFail($id);
        $typedocument->update($validatedData);

        return response()->json(['message' => 'Typedocument updated successfully', 'data' => $typedocument]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $typedocument = Typedocument::findOrFail($id);
        $typedocument->delete();

        return response()->json(['message' => 'Typedocument deleted successfully']);
    }
}

