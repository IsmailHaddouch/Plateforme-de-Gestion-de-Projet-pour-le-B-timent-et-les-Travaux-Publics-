<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RapportAnalystique extends Model
{
    protected $table = 'rapport_analystique';

    protected $primaryKey = 'id_rapport_analystique';

    protected $fillable = [
        'fichier_rapport_analystique',
        'rubrique_rapport_analystique',
        'date_rapport_analystique',
    ];

    protected $dates = [
        'date_rapport_analystique',
    ];

    public $timestamps = false;
}

