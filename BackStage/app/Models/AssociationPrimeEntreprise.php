<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationPrimeEntreprise extends Model
{
    protected $table = 'association_prime_entreprise';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_prime',
        'id_entreprise',
    ];

    public function prime()
    {
        return $this->belongsTo(Prime::class, 'id_prime');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise');
    }
}

