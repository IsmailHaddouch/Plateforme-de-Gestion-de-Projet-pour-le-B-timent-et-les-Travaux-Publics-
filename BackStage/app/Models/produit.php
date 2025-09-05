<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;
    public $timestamps=false;
protected $table="produit";

    protected $primaryKey = 'id_produit';
    protected $fillable = [
        'id_fournisseur',
        'nom_produit',
        'description',
    ];

    /**
     * Le fournisseur associé à ce produit.
     */
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'id_fournisseur', 'id_fournisseur');
    }
}

