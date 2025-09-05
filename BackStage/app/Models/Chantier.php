<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chantier extends Model
{
    protected $table = 'chantier';
    protected $primaryKey = 'id_chantier';
    public $timestamps = false;

    protected $fillable = [
        'nom_chantier',
        'adresse',
        'Lat',
        'Date_debut',
        'Date_fin',
        'budjet',
    ];

    // Vous pouvez ajouter des relations ou des méthodes ici
}
