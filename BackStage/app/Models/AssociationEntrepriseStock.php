<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationEntrepriseStock extends Model
{
    use HasFactory;
    
    protected $table = 'association_stock_entreprise';
    protected $primaryKey = [
        'id_entreprise',
        'id_stock',
    ];
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = [
        'id_entreprise',
        'id_stock',
    ];

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise');
    }

    public function stock()
    {
        return $this->belongsTo(Stock::class, 'id_stock');
    }
}

