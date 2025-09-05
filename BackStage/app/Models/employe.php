<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;

    protected $table = 'employe'; // Nom de la table

    protected $primaryKey = 'id_employe'; // Clé primaire

    protected $fillable = ['nom', 'prenom', 'adresse', 'matricule', 'email']; // Champs remplissables

    // Si vous n'avez pas besoin des timestamps (created_at et updated_at)
    public $timestamps = false;

    // Définition des règles de validation
    public static $rules = [
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'adresse' => 'required|string|max:255',
        'matricule' => 'required|string|max:255',
        'email' => 'nullable|email|max:255', // L'email peut être nullable et doit respecter le format d'email
    ];
}

