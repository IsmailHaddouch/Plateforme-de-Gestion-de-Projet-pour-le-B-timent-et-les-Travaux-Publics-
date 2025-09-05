<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationProjetTache extends Model
{
    protected $table = 'association_projet_tache';
    protected $fillable = [
        'id_projet',
        'id_tache',
    ];

    public function projet()
    {
        return $this->belongsTo(Projet::class, 'id_projet');
    }

    public function tache()
    {
        return $this->belongsTo(Tache::class, 'id_tache');
    }
}

