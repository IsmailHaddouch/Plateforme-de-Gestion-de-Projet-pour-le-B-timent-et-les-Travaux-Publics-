<?php

namespace App\Http\Controllers;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UtilisateurController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $utilisateurs = Utilisateur::with('role')->get();
        return response()->json(['utilisateurs' => $utilisateurs]);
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
            'id_role' => 'required|exists:role,id_role',
            'nom_utilisateur' => 'required|string|max:255',
            'prenom_utilisateur' => 'required|string|max:255',
            'mot_de_pass' => 'required|string|min:6',
            'Email' => 'required|email|unique:utilisateur,Email',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $utilisateur = Utilisateur::create([
            'id_role' => $request->input('id_role'),
            'nom_utilisateur' => $request->input('nom_utilisateur'),
            'prenom_utilisateur' => $request->input('prenom_utilisateur'),
            'mot_de_pass' => bcrypt($request->input('mot_de_pass')),
            'Email' => $request->input('Email'),
        ]);

        return response()->json(['utilisateur' => $utilisateur], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Utilisateur  $utilisateur
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Utilisateur $utilisateur)
    {
        return response()->json(['utilisateur' => $utilisateur]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Utilisateur  $utilisateur
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request ,$id_utilisateur)
    {
        $validator = Validator::make($request->all(), [
            'id_role' => 'required|exists:role,id_role',
            'nom_utilisateur' => 'required|string|max:255',
            'prenom_utilisateur' => 'required|string|max:255',
            'mot_de_pass' => 'required|string|min:6',
            'Email' => 'required|email',
        ]);
        $utilisateur = Utilisateur::findOrFail($id_utilisateur);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $utilisateur->update([
            'id_role' => $request->input('id_role'),
            'nom_utilisateur' => $request->input('nom_utilisateur'),
            'prenom_utilisateur' => $request->input('prenom_utilisateur'),
            'mot_de_pass' => bcrypt($request->input('mot_de_pass')),
            'Email' => $request->input('Email'),
        ]);

        return response()->json(['utilisateur' => $utilisateur]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Utilisateur  $utilisateur
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Utilisateur $utilisateur)
    {
        $utilisateur->delete();
        return response()->json(['message' => 'Utilisateur deleted successfully']);
    }
    public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'Email' => 'required|email',
        'mot_de_pass' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    // Chercher l'utilisateur par Email
    $utilisateur = Utilisateur::where('Email', $request->Email)->first();

    // Vérifier que l'utilisateur existe et que le mot de passe correspond
    if ($utilisateur && Hash::check($request->mot_de_pass, $utilisateur->mot_de_pass)) {
        return response()->json([
            'message' => 'Login successful',
            'utilisateur' => $utilisateur
        ], 200);
    }

    return response()->json(['message' => 'Invalid email or password'], 401);
}
};

