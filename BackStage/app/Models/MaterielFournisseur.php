<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterielFournisseur extends Model
{
    use HasFactory;

    protected $table = 'materiel_fournisseur';
    protected $primaryKey = 'id_materiel';
    public $timestamps = false ;
    protected $fillable = [
        'nom_materiel',
        'quantité_materiel',
    ];
}

