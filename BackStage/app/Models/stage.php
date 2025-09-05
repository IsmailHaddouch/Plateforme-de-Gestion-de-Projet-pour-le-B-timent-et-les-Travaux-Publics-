<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_Stage';
    protected $table = 'stage';
public $timestamps=false;
    protected $fillable = [
        'Stage_Name',
        'Description',
        'Couleur',
        'Date_debut',
        'Date_fin',
    ];

    protected $dates = [
        'Date_debut',
        'Date_fin',
    ];

    public function constructions()
    {
        return $this->belongsToMany(Construction::class, 'construction_stage', 'id_stage', 'id_construction')->withTimestamps();
    }
}

