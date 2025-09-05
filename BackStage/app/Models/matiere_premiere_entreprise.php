<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class matiere_premiere_entreprise extends Model
{
    public $timestamps = false;
    protected $table = 'matiere_premiere_entreprise';

    protected $fillable = [
        'id_matiere_premiere',
        'id_entreprise',
    ];

    public function matierePremiere()
    {
        return $this->belongsTo(MatierePremiere::class, 'id_matiere_premiere');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise');
    }
}

