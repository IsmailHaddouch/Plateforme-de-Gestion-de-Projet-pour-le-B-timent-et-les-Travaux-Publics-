<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationProduitEntreprise extends Model
{
    public $timestamps=false;
    protected $table = 'association_produit_entreprise';
    protected $fillable = [
        'id_produit',
        'id_entreprise',
    ];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_produit');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise');
    }
}
