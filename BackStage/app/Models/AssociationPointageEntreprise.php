<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationPointageEntreprise extends Model
{
    use HasFactory;

    protected $table = 'association_pointage_entreprise';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'id_pointage',
        'id_entreprise',
    ];

    public $timestamps = false;

    public function pointage()
    {
        return $this->belongsTo(Pointage::class, 'id_pointage');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise');
    }
}
