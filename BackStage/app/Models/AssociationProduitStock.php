<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationProduitStock extends Model
{
    protected $table = 'association_produit_stock';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id_produit',
        'id_stock',
        'quantite',
    ];

    /**
     * Relations
     */

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_produit');
    }

    public function stock()
    {
        return $this->belongsTo(Stock::class, 'id_stock');
    }
}

