<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatierePremiere extends Model
{
    use HasFactory;

    protected $table = 'lesmatierspremier';
    protected $primaryKey = 'id_matiere_premiere';
    public $timestamps = false;

    protected $fillable = [
        'Nom_Matière_Première',
        'Description',
    ];

    // Vous pouvez ajouter des relations ou des méthodes ici
}

