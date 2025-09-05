<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timeline extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_Timeline';
public $timestamps=false;
    protected $fillable = [
        'id_Stage',
        'id_projet',
        'Date_debut',
        'date_estimation',
        'Date_fin',
    ];

    // Définition des relations avec les autres tables
    public function stage()
    {
        return $this->belongsTo(Stage::class, 'id_Stage');
    }

    public function projet()
    {
        return $this->belongsTo(Projet::class, 'id_projet');
    }
}
