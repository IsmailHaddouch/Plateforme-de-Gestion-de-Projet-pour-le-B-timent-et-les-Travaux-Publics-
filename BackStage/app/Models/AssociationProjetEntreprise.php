<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationProjetEntreprise extends Model
{
    protected $table = 'association_projet_entreprise';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_projet',
        'id_entreprise',
    ];

    public function projet()
    {
        return $this->belongsTo(Projet::class, 'id_projet');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise');
    }
}

