<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationPrimeEmploye extends Model
{
    use HasFactory;

    protected $table = 'association_prime_employe';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_prime',
        'id_employe',
    ];

    public function prime()
    {
        return $this->belongsTo(Prime::class, 'id_prime');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'id_employe');
    }
}
