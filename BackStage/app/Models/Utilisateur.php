<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    use HasFactory;

    protected $table = 'utilisateur';
    protected $primaryKey = 'id_utilisateur';
    public $timestamps = false;

    protected $fillable = [
       'id_role',
        'nom_utilisateur',
        'prenom_utilisateur',
        'mot_de_pass',
        'Email'
        
        // Ajoutez d'autres champs pertinents ici
    ];

    // Relations
    public function assenieras()
    {
        return $this->hasMany(Asseniera::class, 'id_utilisateur');
    }

    public function assignerPars()
    {
        return $this->hasMany(AssignerPar::class, 'id_utilisateur');
    }

    public function validerPars()
    {
        return $this->hasMany(ValiderPar::class, 'id_utilisateur');
    }
    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role','id_role');
    }
}
