<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationTypePrimeEntreprise extends Model
{
    use HasFactory;

    protected $table = 'association_type_prime_entreprise';

    protected $fillable = [
        'id_type_prime',
        'id_entreprise',
    ];

    public function typePrime()
    {
        return $this->belongsTo(TypePrime::class, 'id_type_prime');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise');
    }
}

