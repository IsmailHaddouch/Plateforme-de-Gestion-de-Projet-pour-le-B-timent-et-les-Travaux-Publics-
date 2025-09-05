<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationEntrepriseMateriel extends Model
{
    protected $table = 'association_entreprise_materiel';
    public $timestamps = false;

    protected $fillable = [
        'id_materiel',
        'id_entreprise',
    ];


    protected $primaryKey = ['id_materiel', 'id_entreprise'];
    public $incrementing = false;

   
    public function materiel()
    {
        return $this->belongsTo(MaterielInterne::class, 'id_materiel', 'id_materiel');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise', 'id_entreprise');
    }
}

