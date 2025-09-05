<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationEntrepriseUtilisateur extends Model
{
    protected $table = 'associationentreprise_utilisateur';
    public $timestamps = false;

    protected $fillable = [
        'id_utilisateur',
        'id_entreprise',
    ];

    protected $primaryKey = ['id_utilisateur', 'id_entreprise'];
    public $incrementing = false;

    
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'id_entreprise', 'id_entreprise');
    }
}
