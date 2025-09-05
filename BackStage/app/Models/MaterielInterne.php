<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterielInterne extends Model
{
    protected $table = 'materiel_interne';
    protected $primaryKey = 'id_materiel';
    public $timestamps = false;

    protected $fillable = [
        'Nom_materiel',
        'Quantité_materiel',
    ];
}
