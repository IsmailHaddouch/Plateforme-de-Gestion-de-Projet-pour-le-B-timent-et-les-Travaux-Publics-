<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationPointageEmployeChantier extends Model
{
    protected $table = 'association_pointage_employe_chantier';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_pointage',
        'id_employe',
        'id_chantier',
    ];

    public function pointage()
    {
        return $this->belongsTo(Pointage::class, 'id_pointage', 'id');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'id_employe', 'id_employe');
    }

    public function chantier()
    {
        return $this->belongsTo(Chantier::class, 'id_chantier', 'id_chantier');
    }
}

