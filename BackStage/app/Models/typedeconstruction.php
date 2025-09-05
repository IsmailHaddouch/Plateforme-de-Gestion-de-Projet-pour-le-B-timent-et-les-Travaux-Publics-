<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeDeConstruction extends Model
{
    use HasFactory;

    protected $table = 'typedeconstruction';
    protected $primaryKey = 'id_typeconst';
    public $timestamps = false; // Si la table n'a pas de colonnes created_at et updated_at

    protected $fillable = [
        'Nom_typeconst',
    ];
}
