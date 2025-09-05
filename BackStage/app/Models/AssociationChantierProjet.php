<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationChantierProjet extends Model
{
    use HasFactory;

    protected $table = 'association_chantier_projet';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_chantier',
        'id_projet',
    ];

    public function echantier()
    {
        return $this->belongsTo(chantier::class, 'id_chantier');
    }

    public function projet()
    {
        return $this->belongsTo(Projet::class, 'id_projet');
    }
}
