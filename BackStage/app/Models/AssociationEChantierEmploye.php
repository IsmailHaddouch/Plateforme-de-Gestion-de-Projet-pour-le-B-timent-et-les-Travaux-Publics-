<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationEChantierEmploye extends Model
{
    protected $table = 'association_chantier_employe'; // Nom de la table

    protected $fillable = ['id_chantier', 'id_employe']; // Champs remplissables

    // Si vous n'avez pas besoin des timestamps (created_at et updated_at)
    public $timestamps = false;

    // Définition des relations avec les autres modèles
    public function echantier()
    {
        return $this->belongsTo(Chantier::class, 'id_chantier');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'id_employe');
    }
}

