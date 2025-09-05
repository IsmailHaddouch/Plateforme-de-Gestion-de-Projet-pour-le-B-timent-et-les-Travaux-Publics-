<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class stype_construction_type_de_construction extends Model
{
    use HasFactory;

    protected $table = 'stype_construction_type_de_construction';
    public $timestamps = false; // Si la table n'a pas de colonnes created_at et updated_at

    protected $fillable = [
        'id_st_constr',
        'id_typeconst',
    ];

    // Si la clé primaire est composite
    protected $primaryKey = null;
    public $incrementing = false;

    // Méthode pour définir les clés primaires
    protected function setKeysForSaveQuery($query)
    {
        return $query->where('id_st_constr', $this->getAttribute('id_st_constr'))
            ->where('id_typeconst', $this->getAttribute('id_typeconst'));
    }

    // Méthodes de relation
    public function sousTypeDeConstruction()
    {
        return $this->belongsTo(SousTypeDeConstruction::class, 'id_st_constr');
    }

    public function typeDeConstruction()
    {
        return $this->belongsTo(TypeDeConstruction::class, 'id_typeconst');
    }
}

