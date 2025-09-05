<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationServicePointage extends Model
{
    protected $table = 'association_service_pointage';

    protected $fillable = [
        'id_service',
        'id_pointage',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service');
    }

    public function pointage()
    {
        return $this->belongsTo(Pointage::class, 'id_pointage');
    }
}
