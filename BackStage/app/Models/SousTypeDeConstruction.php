<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SousTypeDeConstruction extends Model
{
    use HasFactory;

    protected $table = 'soustypedeconstruction';
    protected $primaryKey = 'id_st_constr';
    public $timestamps = false; // Si la table n'a pas de colonnes created_at et updated_at

    protected $fillable = [
        'nom_st_constr',
        'Descripsion',
    ];
}

