<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationMaterielFournisseur extends Model
{
    use HasFactory;

    protected $table = 'rel_materiel_fournisseur';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false ;
    protected $fillable = [
        'materiel_id',
        'fournisseur_id',
    ];

    public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'materiel_id');
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    }
}
