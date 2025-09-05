<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RealiseePar extends Model
{
    use HasFactory;

    protected $table = 'realiseepar';
    protected $primaryKey = null; // Utilisation de clé primaire composite
    public $incrementing = false; // Désactivation de l'incrémentation automatique
    public $timestamps = true; // Activation des timestamps

    protected $fillable = [
        'id_rapport_analystique',
        'id_utilisateur',
    ];

    // Définition des relations
    public function rapportAnalystique()
    {
        return $this->belongsTo(RapportAnalystique::class, 'id_rapport_analystique');
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur');
    }
}

