<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tache extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'tache';
    protected $primaryKey = 'id_tache';
    protected $fillable = [
        'nom_tache',
        'description_tache',
        'date_debut',
        'date_fin',
        'durée_tache',
    ];

    // Relations
    public function assenieras()
    {
        return $this->hasMany(Asseniera::class, 'id_tache');
    }

    public function assignerPars()
    {
        return $this->hasMany(AssignerPar::class, 'id_tache');
    }

    public function validerPars()
    {
        return $this->hasMany(ValiderPar::class, 'id_tache');
    }
}
