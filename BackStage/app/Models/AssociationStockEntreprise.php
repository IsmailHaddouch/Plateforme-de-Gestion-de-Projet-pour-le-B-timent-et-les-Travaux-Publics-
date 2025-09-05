<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationStockEntreprise extends Model
{


    protected $table = 'association_stock_entreprise';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_stock',
        'id_entreprise',
    ];

    public function stock()
    {
        return $this->belongsTo(Stock::class, 'id_stock', 'id_stock');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise', 'id_entreprise');
    }
}

