<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationDepartementService extends Model
{
    use HasFactory;


    protected $table = 'association_departement_service';
    protected $primaryKey = null; // La table n'a pas de clé primaire propre

    public $incrementing = false; // Pour éviter les problèmes liés à l'absence de clé primaire

    protected $fillable = [
        'id_departement',
        'id_service',
    ];

    public $timestamps = false;

    public function departement()
    {
        return $this->belongsTo(Departement::class, 'id_departement');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service');
    }
}

