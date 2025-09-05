<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationMatierePremiereStock extends Model
{
    use HasFactory;

    protected $table = 'association_matiere_premiere_stock';
    public $timestamps = false;

  
    protected $fillable = [
        'id_matiere_premiere',
        'id_stock',
        'quantite',
        'Date_dentree',
        'Date_sortie',
    ];

    public function matierPremier()
    {
        return $this->belongsTo(MatierePremiere::class, 'id_matiere_premiere','id_matiere_premiere');
    }

    public function stock()
    {
        return $this->belongsTo(Stock::class, 'id_stock','id_stock');
    }
}

