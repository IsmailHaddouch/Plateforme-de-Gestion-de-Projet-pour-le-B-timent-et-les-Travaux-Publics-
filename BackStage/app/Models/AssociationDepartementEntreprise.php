<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationDepartementEntreprise extends Model
{
    use HasFactory;

    protected $table = 'association_departement_entreprise';

    protected $fillable = [
        'id_departement',
        'id_entreprise',
    ];

    public function departement()
    {
        return $this->belongsTo(Departement::class, 'id_departement');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise');
    }
}

