<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationMaterielEmploye extends Model
{
    protected $table = 'association_materiel_employe';
 
    protected $fillable = [
        'id_materiel',
        'id_employe',
    ];

    public function materiel()
    {
        return $this->belongsTo(MaterielInterne::class, 'id_materiel');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'id_employe');
    }
}

