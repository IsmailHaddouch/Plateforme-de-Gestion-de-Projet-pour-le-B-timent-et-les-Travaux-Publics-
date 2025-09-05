<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationRisqueEmploye extends Model
{
    protected $table = 'association_risque_employe';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_risque',
        'id_employe',
    ];

    public function risque()
    {
        return $this->belongsTo(Risque::class, 'id_risque');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'id_employe');
    }
}

