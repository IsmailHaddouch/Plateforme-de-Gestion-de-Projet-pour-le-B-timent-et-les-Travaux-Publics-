<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationTypeConstructionProjet extends Model
{
    protected $table = 'association_type_construction_projet';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_typeconst',
        'id_projet',
    ];

    public function typeConstruction()
    {
        return $this->belongsTo(TypeDeConstruction::class, 'id_type_construction', 'id_type_construction');
    }

    public function projet()
    {
        return $this->belongsTo(Projet::class, 'id_projet', 'id_projet');
    }
}
