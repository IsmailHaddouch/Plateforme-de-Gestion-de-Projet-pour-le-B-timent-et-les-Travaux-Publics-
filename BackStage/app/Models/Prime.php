<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prime extends Model
{
    use HasFactory;
public $timestamps=false;
    protected $table = 'prime';
    protected $primaryKey = 'id_prime';

    protected $fillable = [
        'id_type_prime',
        'nom_prime',
        'montant',
    ];

    public function typePrime()
    {
        return $this->belongsTo(TypePrime::class, 'id_type_prime');
    }
}

