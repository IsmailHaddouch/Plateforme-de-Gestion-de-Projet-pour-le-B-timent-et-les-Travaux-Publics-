<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationPlanificationProjet extends Model
{
    use HasFactory;

    protected $table = 'planification_projet';

    public $timestamps = false;

    protected $fillable = [
        'id_planification',
        'id_projet',
    ];

    public function planification()
    {
        return $this->belongsTo(Planification::class, 'id_planification');
    }

    public function projet()
    {
        return $this->belongsTo(Projet::class, 'id_projet');
    }
}

